<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenilaianKinerja;
use App\Services\StatistikKinerja;
use App\Services\StatistikSdm;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Dashboard Performa HR (baca-saja). Bulan dipilih lewat ?periode=Y-m (bawaan: bulan ini,
 * tidak boleh melewati bulan ini) dan divisi lewat ?divisi=Nama. Hitungan ringkasan dan aturan
 * kategori memakai StatistikKinerja, sama dengan panel Personalia.
 */
class PerformaController extends Controller
{
    /** Warna irisan donut KPI per kategori. */
    protected const WARNA_KATEGORI = [
        'sangat' => 'var(--green)',
        'baik' => 'var(--blue)',
        'cukup' => 'var(--amber)',
        'perlu' => 'var(--red)',
    ];

    public function index(Request $request): View
    {
        $bulanIni = Carbon::today()->startOfMonth();
        $periode = $this->bacaPeriode($request->get('periode'), $bulanIni);

        // Divisi yang bisa dipilih: hanya yang punya karyawan aktif
        $daftarDivisi = StatistikSdm::karyawanAktif()
            ->whereNotNull('division')
            ->distinct()
            ->orderBy('division')
            ->pluck('division');

        $divisi = trim((string) $request->get('divisi'));
        if (! $daftarDivisi->contains($divisi)) {
            $divisi = '';
        }

        // Satu query untuk 6 bulan yang berakhir di bulan terpilih, lalu dikelompokkan per bulan
        $awal = $periode->copy()->subMonthsNoOverflow(5);
        $perBulan = PenilaianKinerja::with('karyawan')
            ->whereBetween('periode', [$awal->toDateString(), $periode->toDateString()])
            ->get()
            ->groupBy(fn ($p) => $p->periode->format('Y-m'));

        // Saring per divisi (kalau dipilih)
        $saring = fn (Collection $data) => $divisi === ''
            ? $data
            : $data->filter(fn ($p) => $p->karyawan?->division === $divisi)->values();

        $kunciIni = $periode->format('Y-m');
        $kunciLalu = $periode->copy()->subMonthNoOverflow()->format('Y-m');

        $dataSemuaDivisi = $perBulan->get($kunciIni, collect());
        $dataIni = $saring($dataSemuaDivisi);
        $dataLalu = $saring($perBulan->get($kunciLalu, collect()));

        // ===== Kartu statistik =====
        // Pembagi: karyawan aktif saat ini (di divisi terpilih, kalau ada), sama dengan panel Personalia.
        $karyawanAktif = StatistikSdm::karyawanAktif()
            ->when($divisi !== '', fn ($q) => $q->where('division', $divisi))
            ->count();

        $ringkasan = StatistikKinerja::ringkasan($dataIni, $dataLalu);

        $karyawanDievaluasi = $ringkasan['dinilai'];
        $persenEvaluasi = $karyawanAktif > 0
            ? min(100, (int) round($karyawanDievaluasi / $karyawanAktif * 100))
            : 0;

        $rataPencapaian = $ringkasan['rataPencapaian'];
        $deltaPencapaian = $ringkasan['deltaPencapaian'];

        $targetTercapaiOrang = $ringkasan['targetTercapai'];
        $targetTercapaiPersen = $karyawanDievaluasi > 0
            ? (int) round($targetTercapaiOrang / $karyawanDievaluasi * 100)
            : 0;

        $topPerformerCount = $ringkasan['topPerformer'];

        // ===== Tren pencapaian & tren skor (6 bulan yang berakhir di bulan terpilih) =====
        $pencapaianTrend = [];
        $trenSkorTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = $periode->copy()->subMonthsNoOverflow($i);
            $data = $saring($perBulan->get($bulan->format('Y-m'), collect()));
            $label = $bulan->copy()->locale('id')->translatedFormat('M');

            $pencapaianTrend[$label] = StatistikKinerja::rataPencapaianBulat($data);
            $trenSkorTrend[$label] = StatistikKinerja::rata($data, 'skor', 1);
        }

        // ===== Pencapaian per divisi (bulan terpilih, semua divisi sebagai pembanding) =====
        $pencapaianPerDivisi = $dataSemuaDivisi
            ->groupBy(fn ($p) => $p->karyawan?->division ?? 'Tanpa Divisi')
            ->map(fn ($g) => (int) round($g->avg('pencapaian')))
            ->sortDesc()
            ->toArray();

        // ===== Donut pencapaian KPI =====
        $teksKategori = StatistikKinerja::rentangKategori();
        $jumlahKategori = array_fill_keys(array_keys($teksKategori), 0);

        foreach ($dataIni as $p) {
            $jumlahKategori[StatistikKinerja::kodeKategori($p->pencapaian)]++;
        }

        $kpiList = [];
        $stops = [];
        $kumulatif = 0;

        foreach ($teksKategori as $kode => $label) {
            $jumlah = $jumlahKategori[$kode];
            $warna = self::WARNA_KATEGORI[$kode];

            $mulai = $karyawanDievaluasi > 0 ? round($kumulatif / $karyawanDievaluasi * 100, 2) : 0;
            $kumulatif += $jumlah;
            $selesai = $karyawanDievaluasi > 0 ? round($kumulatif / $karyawanDievaluasi * 100, 2) : 0;

            $stops[] = "{$warna} {$mulai}% {$selesai}%";
            $kpiList[$label] = [
                'persen' => $karyawanDievaluasi > 0 ? (int) round($jumlah / $karyawanDievaluasi * 100) : 0,
                'color' => $warna,
            ];
        }

        $kpiDonutCss = $karyawanDievaluasi > 0 ? implode(', ', $stops) : '#E5E7EB 0% 100%';

        // ===== Rata-rata skor kinerja (bintang) =====
        $rataSkorAngka = $ringkasan['rataSkor'];
        $rataSkorKinerja = number_format($rataSkorAngka, 1, ',', '.');

        // ===== Top 5 performer =====
        $topPerformers = StatistikKinerja::topPerformers($dataIni)
            ->map(fn ($p, $i) => [
                'karyawan_id' => $p->karyawan_id,
                'nama' => ($i + 1) . '. ' . ($p->karyawan?->name ?? '-'),
                'divisi' => $p->karyawan?->division ?? '-',
                'skor' => number_format($p->skor, 1, ',', '.'),
                'pencapaian' => (int) round($p->pencapaian),
            ])
            ->all();

        return view('admin.hr.performa.dashboard', compact(
            'periode',
            'divisi',
            'daftarDivisi',
            'karyawanAktif',
            'karyawanDievaluasi',
            'persenEvaluasi',
            'rataPencapaian',
            'deltaPencapaian',
            'targetTercapaiPersen',
            'targetTercapaiOrang',
            'topPerformerCount',
            'pencapaianTrend',
            'pencapaianPerDivisi',
            'kpiDonutCss',
            'kpiList',
            'rataSkorAngka',
            'rataSkorKinerja',
            'topPerformers',
            'trenSkorTrend'
        ) + ['maksBulan' => $bulanIni->format('Y-m')]);
    }

    /** Baca bulan dari URL (format Y-m); kosong, tidak valid, atau melewati bulan ini jatuh ke bulan ini. */
    protected function bacaPeriode(?string $nilai, Carbon $bulanIni): Carbon
    {
        if ($nilai) {
            try {
                // Tanda "!" supaya hari otomatis tanggal 1
                $periode = Carbon::createFromFormat('!Y-m', $nilai)->startOfMonth();

                return $periode->greaterThan($bulanIni) ? $bulanIni->copy() : $periode;
            } catch (\Throwable $e) {
                // jatuh ke bulan ini
            }
        }

        return $bulanIni->copy();
    }
}