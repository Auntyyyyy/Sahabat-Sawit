<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\K3Statistik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class K3StatistikController extends Controller
{
    // Kolom jumlah kejadian yang boleh dikosongkan (dianggap 0)
    private const KOLOM_ANGKA = [
        'fatality', 'lost_time', 'restricted_work', 'medical_treatment', 'first_aid',
        'hari_hilang', 'kerusakan_properti', 'insiden_lingkungan',
    ];

    // Rekap setahun — GET /k3/statistik
    public function index(Request $request): View
    {
        $tahunIni = (int) now('Asia/Jakarta')->format('Y');
        $tahun = (int) $request->input('tahun', $tahunIni);

        // 12 bulan, yang belum diisi bernilai null
        $records = K3Statistik::where('tahun', $tahun)->get()->keyBy('bulan');
        $bulanData = collect(range(1, 12))->mapWithKeys(fn ($b) => [$b => $records->get($b)]);

        // Total setahun (YTD)
        $ytd = [
            'manhour'            => (int) $records->sum('manhour'),
            'fatality'           => (int) $records->sum('fatality'),
            'lost_time'          => (int) $records->sum('lost_time'),
            'restricted_work'    => (int) $records->sum('restricted_work'),
            'medical_treatment'  => (int) $records->sum('medical_treatment'),
            'first_aid'          => (int) $records->sum('first_aid'),
            'hari_hilang'        => (int) $records->sum('hari_hilang'),
            'kerusakan_properti' => (int) $records->sum('kerusakan_properti'),
            'insiden_lingkungan' => (int) $records->sum('insiden_lingkungan'),
        ];
        $ytd['lti'] = $ytd['fatality'] + $ytd['lost_time'];
        $ytd['lti_fr'] = K3Statistik::hitungRasio($ytd['lti'], $ytd['manhour']);
        $ytd['lti_sr'] = K3Statistik::hitungRasio($ytd['hari_hilang'], $ytd['manhour']);
        $ytd['bulan_terisi'] = $records->count();

        // Jam kerja aman: total jam kerja sejak bulan LTI terakhir (bulan LTI itu sendiri tidak dihitung)
        $terakhirLti = K3Statistik::whereRaw('(fatality + lost_time) > 0')
            ->orderByDesc('tahun')->orderByDesc('bulan')
            ->first();

        $jamAman = K3Statistik::query()
            ->when($terakhirLti, function ($q) use ($terakhirLti) {
                $q->where(function ($w) use ($terakhirLti) {
                    $w->where('tahun', '>', $terakhirLti->tahun)
                      ->orWhere(function ($x) use ($terakhirLti) {
                          $x->where('tahun', $terakhirLti->tahun)->where('bulan', '>', $terakhirLti->bulan);
                      });
                });
            })
            ->sum('manhour');

        $tahunList = K3Statistik::query()
            ->select('tahun')->distinct()->pluck('tahun')
            ->push($tahunIni)->unique()->sortDesc()->values();

        return view('admin.k3.statistik.index', [
            'tahun'       => $tahun,
            'tahunList'   => $tahunList,
            'bulanData'   => $bulanData,
            'ytd'         => $ytd,
            'terakhirLti' => $terakhirLti,
            'jamAman'     => (int) $jamAman,
        ]);
    }

    // Form tambah — GET /k3/statistik/create (boleh ?tahun=2026&bulan=3 untuk mengisi awal)
    public function create(Request $request): View
    {
        $statistik = new K3Statistik([
            'tahun' => (int) $request->query('tahun', now('Asia/Jakarta')->format('Y')),
            'bulan' => (int) $request->query('bulan', now('Asia/Jakarta')->format('n')),
        ]);

        return view('admin.k3.statistik.form', compact('statistik'));
    }

    // Simpan rekap bulan baru — POST /k3/statistik
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['user_id'] = auth()->id();

        K3Statistik::create($data);

        return redirect()->route('k3.statistik.index', ['tahun' => $data['tahun']])
            ->with('success', 'Rekap bulan ' . K3Statistik::NAMA_BULAN[$data['bulan']] . ' ' . $data['tahun'] . ' berhasil ditambahkan.');
    }

    // Form edit — GET /k3/statistik/{statistik}/edit
    public function edit(K3Statistik $statistik): View
    {
        return view('admin.k3.statistik.form', compact('statistik'));
    }

    // Simpan perubahan — PUT /k3/statistik/{statistik}
    public function update(Request $request, K3Statistik $statistik): RedirectResponse
    {
        $data = $this->validateData($request, $statistik->id);

        $statistik->update($data);

        return redirect()->route('k3.statistik.index', ['tahun' => $data['tahun']])
            ->with('success', 'Rekap bulan ' . K3Statistik::NAMA_BULAN[$data['bulan']] . ' ' . $data['tahun'] . ' berhasil diperbarui.');
    }

    // Hapus — DELETE /k3/statistik/{statistik}
    public function destroy(K3Statistik $statistik): RedirectResponse
    {
        $tahun = $statistik->tahun;
        $statistik->delete();

        return redirect()->route('k3.statistik.index', ['tahun' => $tahun])
            ->with('success', 'Rekap bulan berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $aturan = [
            'tahun'   => ['required', 'integer', 'between:2000,2100'],
            'bulan'   => [
                'required', 'integer', 'between:1,12',
                // Satu bulan hanya boleh punya satu rekap
                Rule::unique('k3_statistik', 'bulan')
                    ->where(fn ($q) => $q->where('tahun', $request->input('tahun')))
                    ->ignore($ignoreId),
            ],
            'manhour' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];

        foreach (self::KOLOM_ANGKA as $kolom) {
            $aturan[$kolom] = ['nullable', 'integer', 'min:0', 'max:1000000'];
        }

        $data = $request->validate($aturan, [
            'bulan.unique'     => 'Rekap untuk bulan dan tahun ini sudah ada. Silakan edit rekap yang sudah ada.',
            'manhour.required' => 'Jam kerja (manhour) wajib diisi. Isi 0 kalau belum ada datanya.',
            '*.integer'        => 'Harus berupa angka bulat.',
            '*.min'            => 'Tidak boleh negatif.',
        ]);

        // Kolom jumlah kejadian yang dikosongkan dianggap 0
        foreach (self::KOLOM_ANGKA as $kolom) {
            $data[$kolom] = (int) ($data[$kolom] ?? 0);
        }

        return $data;
    }
}