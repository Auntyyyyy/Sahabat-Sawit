<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenilaianKinerja;
use App\Services\StatistikKinerja;
use App\Services\StatistikSdm;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PerformaController extends Controller
{
    /** Warna irisan donut KPI per kategori. */
    protected const WARNA_KATEGORI = [
        'sangat' => 'var(--green)',
        'baik' => 'var(--blue)',
        'cukup' => 'var(--amber)',
        'perlu' => 'var(--red)',
    ];

    public function index(): View
    {
        $bulanIni = Carbon::today()->startOfMonth();
        $awal = $bulanIni->copy()->subMonthsNoOverflow(5);

        // Satu query untuk 6 bulan terakhir, lalu dikelompokkan per bulan
        $perBulan = PenilaianKinerja::with('karyawan')
            ->whereBetween('periode', [$awal->toDateString(), $bulanIni->toDateString()])
            ->get()
            ->groupBy(fn ($p) => $p->periode->format('Y-m'));

        $dataIni = $perBulan->get($bulanIni->format('Y-m'), collect());
        $dataLalu = $perBulan->get($bulanIni->copy()->subMonthNoOverflow()->format('Y-m'), collect());

        // ===== Kartu statistik =====
        // Pembagi memakai karyawan aktif (definisi bersama), sama dengan panel Personalia.
        $karyawanAktif = StatistikSdm::jumlahKaryawanAktif();
        $karyawanDievaluasi = $dataIni->count();
        $persenEvaluasi = $karyawanAktif > 0
            ? min(100, (int) round($karyawanDievaluasi / $karyawanAktif * 100))
            : 0;

        $rataPencapaian = (int) round(StatistikKinerja::rata($dataIni, 'pencapaian'));

        // Kosong (null) kalau belum ada data di salah satu bulan, supaya tidak tampil "0% vs bulan lalu"
        $deltaPencapaian = ($dataIni->isEmpty() || $dataLalu->isEmpty())
            ? null
            : $rataPencapaian - (int) round(StatistikKinerja::rata($dataLalu, 'pencapaian'));

        $targetTercapaiOrang = $dataIni
            ->filter(fn ($p) => $p->pencapaian >= StatistikKinerja::BATAS_TARGET_TERCAPAI)
            ->count();
        $targetTercapaiPersen = $karyawanDievaluasi > 0
            ? (int) round($targetTercapaiOrang / $karyawanDievaluasi * 100)
            : 0;

        $topPerformerCount = $dataIni
            ->filter(fn ($p) => $p->skor >= StatistikKinerja::BATAS_TOP_PERFORMER)
            ->count();

        // ===== Tren pencapaian & tren skor (6 bulan terakhir) =====
        $pencapaianTrend = [];
        $trenSkorTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = $bulanIni->copy()->subMonthsNoOverflow($i);
            $data = $perBulan->get($bulan->format('Y-m'), collect());
            $label = $bulan->translatedFormat('M');

            $pencapaianTrend[$label] = (int) round(StatistikKinerja::rata($data, 'pencapaian'));
            $trenSkorTrend[$label] = StatistikKinerja::rata($data, 'skor', 1);
        }

        // ===== Pencapaian per divisi (bulan ini) =====
        $pencapaianPerDivisi = $dataIni
            ->groupBy(fn ($p) => $p->karyawan?->division ?? 'Tanpa Divisi')
            ->map(fn ($g) => (int) round($g->avg('pencapaian')))
            ->sortDesc()
            ->toArray();

        // ===== Donut pencapaian KPI (bulan ini) =====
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
        $rataSkorAngka = StatistikKinerja::rata($dataIni, 'skor', 1);
        $rataSkorKinerja = number_format($rataSkorAngka, 1, ',', '.');

        // ===== Top 5 performer: urut skor tertinggi, lalu pencapaian tertinggi =====
        $topPerformers = $dataIni
            ->sort(fn ($a, $b) => [$b->skor, $b->pencapaian] <=> [$a->skor, $a->pencapaian])
            ->take(5)
            ->values()
            ->map(fn ($p, $i) => [
                'nama' => ($i + 1) . '. ' . ($p->karyawan?->name ?? '-'),
                'divisi' => $p->karyawan?->division ?? '-',
                'skor' => number_format($p->skor, 1, ',', '.'),
                'pencapaian' => (int) round($p->pencapaian),
            ])
            ->all();

        return view('admin.hr.performa.dashboard', compact(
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
        ));
    }
}