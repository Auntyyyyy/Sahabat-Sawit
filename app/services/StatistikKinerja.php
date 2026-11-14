<?php

namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Satu tempat untuk aturan dan hitungan penilaian kinerja yang dipakai bersama
 * panel HR dan Personalia, supaya angkanya selalu sama di kedua panel.
 */
class StatistikKinerja
{
    /** Pencapaian minimal (%) agar dihitung "target tercapai". */
    public const BATAS_TARGET_TERCAPAI = 85;

    /** Skor minimal (skala 1-5) agar dihitung "top performer". */
    public const BATAS_TOP_PERFORMER = 4.5;

    /**
     * Batas bawah pencapaian (%) tiap kategori KPI, dari yang tertinggi.
     * Pencapaian di bawah batas terakhir masuk kategori "perlu".
     */
    public const BATAS = [
        'sangat' => 90,
        'baik' => 75,
        'cukup' => 60,
    ];

    public const LABEL = [
        'sangat' => 'Sangat Baik',
        'baik' => 'Baik',
        'cukup' => 'Cukup',
        'perlu' => 'Perlu Peningkatan',
    ];

    /** Kode kategori KPI dari persen pencapaian. */
    public static function kodeKategori(float $pencapaian): string
    {
        foreach (self::BATAS as $kode => $min) {
            if ($pencapaian >= $min) {
                return $kode;
            }
        }

        return 'perlu';
    }

    /**
     * Label kategori beserta rentangnya untuk legenda donut, dibangun dari BATAS,
     * misalnya: sangat => "Sangat Baik (90 - 100%)", perlu => "Perlu Peningkatan (< 60%)".
     *
     * @return array<string, string>
     */
    public static function rentangKategori(): array
    {
        $teks = [];
        $atas = 100;
        $terakhir = 0;

        foreach (self::BATAS as $kode => $min) {
            $teks[$kode] = self::LABEL[$kode] . " ({$min} - {$atas}%)";
            $atas = $min - 1;
            $terakhir = $min;
        }

        $teks['perlu'] = self::LABEL['perlu'] . " (< {$terakhir}%)";

        return $teks;
    }

    /**
     * Kondisi SQL untuk menyaring penilaian menurut kategori (pencapaian = realisasi / target x 100),
     * dibangun dari BATAS dan sudah diberi kurung supaya aman digabung dengan kondisi lain.
     * Mengembalikan null kalau kode kategori tidak dikenal.
     */
    public static function kondisiKategori(string $kode, string $kolomTarget, string $kolomRealisasi): ?string
    {
        if (! array_key_exists($kode, self::LABEL)) {
            return null;
        }

        $t = $kolomTarget;
        $r = $kolomRealisasi;
        $batas = array_values(self::BATAS);
        $urutan = array_keys(self::BATAS);

        if ($kode === 'perlu') {
            $terendah = end($batas);

            return "({$t} <= 0 OR {$r} * 100 < {$t} * {$terendah})";
        }

        $posisi = array_search($kode, $urutan, true);
        $kondisi = "{$t} > 0 AND {$r} * 100 >= {$t} * " . self::BATAS[$kode];

        if ($posisi > 0) {
            $kondisi .= " AND {$r} * 100 < {$t} * " . $batas[$posisi - 1];
        }

        return "({$kondisi})";
    }

    /**
     * Ringkasan satu bulan dari kumpulan penilaian (dengan bulan sebelumnya sebagai pembanding).
     *
     * @return array{dinilai:int, rataPencapaian:int, deltaPencapaian:?int, rataSkor:float, targetTercapai:int, topPerformer:int}
     */
    public static function ringkasan(Collection $bulanIni, ?Collection $bulanLalu = null): array
    {
        $dinilai = $bulanIni->count();
        $rataPencapaian = self::rataPencapaianBulat($bulanIni);

        // Kosong (null) kalau salah satu bulan belum punya data
        $delta = ($dinilai > 0 && $bulanLalu !== null && $bulanLalu->isNotEmpty())
            ? $rataPencapaian - self::rataPencapaianBulat($bulanLalu)
            : null;

        return [
            'dinilai' => $dinilai,
            'rataPencapaian' => $rataPencapaian,
            'deltaPencapaian' => $delta,
            'rataSkor' => $dinilai > 0 ? round($bulanIni->avg('skor'), 1) : 0.0,
            'targetTercapai' => $bulanIni
                ->filter(fn ($p) => $p->pencapaian >= self::BATAS_TARGET_TERCAPAI)
                ->count(),
            'topPerformer' => $bulanIni
                ->filter(fn ($p) => $p->skor >= self::BATAS_TOP_PERFORMER)
                ->count(),
        ];
    }

    /** Rata-rata pencapaian dibulatkan ke persen bulat; 0 kalau kosong. */
    public static function rataPencapaianBulat(Collection $data): int
    {
        return $data->isEmpty() ? 0 : (int) round($data->avg('pencapaian'));
    }

    /** Penilai teratas: skor tertinggi, lalu pencapaian tertinggi. */
    public static function topPerformers(Collection $data, int $jumlah = 5): Collection
    {
        return $data
            ->sort(fn ($a, $b) => [$b->skor, $b->pencapaian] <=> [$a->skor, $a->pencapaian])
            ->take($jumlah)
            ->values();
    }

    /** Rata-rata satu field dari kumpulan penilaian; 0 kalau kosong. */
    public static function rata(Collection $data, string $field, int $presisi = 2): float
    {
        return $data->isEmpty() ? 0.0 : round($data->avg($field), $presisi);
    }
}