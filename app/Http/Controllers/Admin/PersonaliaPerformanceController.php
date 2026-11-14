<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Services\StatistikKinerja;
use App\Services\StatistikSdm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Menu Performance: memantau dan mengelola penilaian kinerja karyawan per bulan.
 * Satu karyawan punya satu penilaian per bulan (periode selalu tanggal 1).
 * Persen pencapaian dihitung otomatis dari realisasi dan target (accessor di model);
 * skor 1 sampai 5 diisi manual oleh penilai.
 *
 * Aturan dan hitungan ringkasan (ambang, kategori KPI, rata-rata) ada di StatistikKinerja,
 * dipakai bersama dengan panel HR.
 */
class PersonaliaPerformanceController extends Controller
{
    /** Status karyawan yang dianggap sudah tidak aktif. */
    protected array $statusTidakAktif = ['resign', 'nonaktif'];

    /** Kategori KPI (kode => label). Batasnya ada di StatistikKinerja. */
    public const KATEGORI = StatistikKinerja::LABEL;

    // =====================================================================
    // DAFTAR + PANTAUAN
    // =====================================================================
    public function index(Request $request): View
    {
        $periode = $this->bacaPeriode($request->get('periode'));
        $periodeStr = $periode->toDateString();

        // ===== Tabel penilaian (terpengaruh filter) =====
        $query = PenilaianKinerja::query()
            ->with('karyawan')
            ->join('karyawans', 'karyawans.id', '=', 'penilaian_kinerjas.karyawan_id')
            ->select('penilaian_kinerjas.*')
            ->where('penilaian_kinerjas.periode', $periodeStr);

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('karyawans.name', 'like', "%{$search}%")
                    ->orWhere('karyawans.position', 'like', "%{$search}%");
            });
        }

        if ($division = $request->get('division')) {
            $query->where('karyawans.division', $division);
        }

        $this->filterKategori($query, $request->get('kategori'));

        $records = $query->orderBy('karyawans.name')->paginate(15)->withQueryString();
        $records->through(function ($p) {
            $p->setAttribute('kategori', $this->kategori($p->pencapaian));
            return $p;
        });

        // ===== Ringkasan bulan terpilih (tidak terpengaruh filter) =====
        $semua = PenilaianKinerja::with('karyawan')->where('periode', $periodeStr)->get();
        $bulanLalu = PenilaianKinerja::where('periode', $periode->copy()->subMonth()->toDateString())->get();

        $ringkasan = StatistikKinerja::ringkasan($semua, $bulanLalu);
        $topPerformers = StatistikKinerja::topPerformers($semua);

        $karyawanAktif = StatistikSdm::jumlahKaryawanAktif();

        // ===== Karyawan aktif yang belum dinilai bulan ini =====
        $belumQuery = Karyawan::whereNotIn('status', $this->statusTidakAktif)
            ->whereNotIn('id', $semua->pluck('karyawan_id'));
        $jumlahBelumDinilai = (clone $belumQuery)->count();
        $belumDinilai = $belumQuery->orderBy('name')->limit(8)->get();

        $divisions = Karyawan::select('division')->distinct()->orderBy('division')->pluck('division');

        return view('admin.personalia.performance.index', [
            'periode' => $periode,
            'records' => $records,
            'divisions' => $divisions,
            'kategoriOptions' => self::KATEGORI,
            'karyawanAktif' => $karyawanAktif,
            'dinilai' => $ringkasan['dinilai'],
            'rataPencapaian' => $ringkasan['rataPencapaian'],
            'deltaPencapaian' => $ringkasan['deltaPencapaian'],
            'rataSkor' => $ringkasan['rataSkor'],
            'targetTercapai' => $ringkasan['targetTercapai'],
            'topPerformerCount' => $ringkasan['topPerformer'],
            'topPerformers' => $topPerformers,
            'jumlahBelumDinilai' => $jumlahBelumDinilai,
            'belumDinilai' => $belumDinilai,
            // Untuk keterangan di kartu ringkasan, supaya tidak diketik manual di view
            'batasTargetTercapai' => StatistikKinerja::BATAS_TARGET_TERCAPAI,
            'batasTopPerformer' => number_format(StatistikKinerja::BATAS_TOP_PERFORMER, 1, ',', '.'),
        ]);
    }

    // =====================================================================
    // TAMBAH
    // =====================================================================
    public function create(Request $request): View
    {
        return view('admin.personalia.performance.form', $this->dataForm(
            new PenilaianKinerja(),
            $request->get('karyawan_id'),
            $this->bacaPeriode($request->get('periode'))->format('Y-m')
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        PenilaianKinerja::create($data);

        return redirect()
            ->route('personalia.performance.index', ['periode' => substr($data['periode'], 0, 7)])
            ->with('success', 'Penilaian kinerja berhasil ditambahkan.');
    }

    // =====================================================================
    // UBAH
    // =====================================================================
    public function edit(PenilaianKinerja $penilaian): View
    {
        return view('admin.personalia.performance.form', $this->dataForm(
            $penilaian,
            $penilaian->karyawan_id,
            $penilaian->periode->format('Y-m')
        ));
    }

    public function update(Request $request, PenilaianKinerja $penilaian): RedirectResponse
    {
        $data = $this->validasi($request, $penilaian->id);

        $penilaian->update($data);

        return redirect()
            ->route('personalia.performance.index', ['periode' => substr($data['periode'], 0, 7)])
            ->with('success', 'Penilaian kinerja berhasil diperbarui.');
    }

    // =====================================================================
    // HAPUS
    // =====================================================================
    public function destroy(PenilaianKinerja $penilaian): RedirectResponse
    {
        $periode = $penilaian->periode->format('Y-m');
        $penilaian->delete();

        return redirect()
            ->route('personalia.performance.index', ['periode' => $periode])
            ->with('success', 'Penilaian kinerja berhasil dihapus.');
    }

    // =====================================================================
    // BANTUAN
    // =====================================================================

    /** Kategori KPI dari persen pencapaian (batas ada di StatistikKinerja). */
    protected function kategori(float $pencapaian): array
    {
        $kode = StatistikKinerja::kodeKategori($pencapaian);

        return ['kode' => $kode, 'label' => StatistikKinerja::LABEL[$kode]];
    }

    /** Terapkan filter kategori langsung di query (pencapaian = realisasi / target x 100). */
    protected function filterKategori($query, ?string $kategori): void
    {
        $kondisi = StatistikKinerja::kondisiKategori(
            (string) $kategori,
            'penilaian_kinerjas.target',
            'penilaian_kinerjas.realisasi'
        );

        if ($kondisi !== null) {
            $query->whereRaw($kondisi);
        }
    }

    /** Data yang dibutuhkan form tambah dan ubah. */
    protected function dataForm(PenilaianKinerja $penilaian, $karyawanTerpilih, string $periodeDefault): array
    {
        // Hanya karyawan aktif yang bisa dipilih (ditambah karyawan milik penilaian yang sedang diubah)
        $karyawans = Karyawan::where(function ($q) use ($penilaian) {
            $q->whereNotIn('status', $this->statusTidakAktif);
            if ($penilaian->exists) {
                $q->orWhere('id', $penilaian->karyawan_id);
            }
        })->orderBy('name')->get();

        return [
            'penilaian' => $penilaian,
            'karyawans' => $karyawans,
            'karyawanTerpilih' => $karyawanTerpilih,
            'periodeDefault' => $periodeDefault,
        ];
    }

    protected function validasi(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'karyawan_id' => ['required', 'integer', 'exists:karyawans,id'],
            'periode' => ['required', 'date_format:Y-m'],
            'target' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'realisasi' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'skor' => ['required', 'numeric', 'between:1,5'],
        ], [
            'periode.date_format' => 'Pilih bulan penilaian.',
            'target.gt' => 'Target harus lebih dari 0.',
            'skor.between' => 'Skor harus antara 1 dan 5.',
        ]);

        // Periode disimpan sebagai tanggal 1 di bulan yang dinilai
        $periode = Carbon::createFromFormat('!Y-m', $data['periode'])->toDateString();

        // Satu karyawan hanya boleh punya satu penilaian per bulan
        $sudahAda = PenilaianKinerja::where('karyawan_id', $data['karyawan_id'])
            ->where('periode', $periode)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'periode' => 'Karyawan ini sudah punya penilaian untuk bulan tersebut.',
            ]);
        }

        $data['periode'] = $periode;
        $data['skor'] = round((float) $data['skor'], 1);

        return $data;
    }

    /** Baca bulan dari URL (format Y-m); kalau kosong atau tidak valid, pakai bulan ini. */
    protected function bacaPeriode(?string $nilai): Carbon
    {
        if ($nilai) {
            try {
                // Tanda "!" supaya hari otomatis tanggal 1 (bukan tanggal hari ini)
                return Carbon::createFromFormat('!Y-m', $nilai)->startOfMonth();
            } catch (\Throwable $e) {
                // jatuh ke bulan ini
            }
        }

        return Carbon::today()->startOfMonth();
    }
}