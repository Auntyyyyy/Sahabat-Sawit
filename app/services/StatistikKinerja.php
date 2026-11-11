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

    /** Rata-rata satu field dari kumpulan penilaian; 0 kalau kosong. */
    public static function rata(Collection $data, string $field, int $presisi = 2): float
    {
        return $data->isEmpty() ? 0.0 : round($data->avg($field), $presisi);
    }
}