<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class K3Statistik extends Model
{
    protected $table = 'k3_statistik';

    protected $fillable = [
        'tahun',
        'bulan',
        'manhour',
        'fatality',
        'lost_time',
        'restricted_work',
        'medical_treatment',
        'first_aid',
        'hari_hilang',
        'kerusakan_properti',
        'insiden_lingkungan',
        'catatan',
        'user_id',
    ];

    protected $casts = [
        'tahun'              => 'integer',
        'bulan'              => 'integer',
        'manhour'            => 'integer',
        'fatality'           => 'integer',
        'lost_time'          => 'integer',
        'restricted_work'    => 'integer',
        'medical_treatment'  => 'integer',
        'first_aid'          => 'integer',
        'hari_hilang'        => 'integer',
        'kerusakan_properti' => 'integer',
        'insiden_lingkungan' => 'integer',
    ];

    // Pengali rumus LTI FR dan LTI SR (per sekian jam kerja).
    // Yang umum 1.000.000, tetapi ada perusahaan yang memakai 200.000.
    // Ubah angka ini kalau acuan perusahaan berbeda.
    public const FAKTOR = 1000000;

    public const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function getNamaBulanAttribute(): string
    {
        return self::NAMA_BULAN[$this->bulan] ?? (string) $this->bulan;
    }

    // LTI = kasus meninggal dunia + kasus cedera dengan hari kerja hilang
    public function getJumlahLtiAttribute(): int
    {
        return $this->fatality + $this->lost_time;
    }

    // LTI FR = jumlah LTI x FAKTOR / jam kerja. Null kalau jam kerja belum diisi.
    public function getLtiFrAttribute(): ?float
    {
        return self::hitungRasio($this->jumlah_lti, $this->manhour);
    }

    // LTI SR = hari hilang x FAKTOR / jam kerja. Null kalau jam kerja belum diisi.
    public function getLtiSrAttribute(): ?float
    {
        return self::hitungRasio($this->hari_hilang, $this->manhour);
    }

    // Dipakai juga untuk total setahun (YTD)
    public static function hitungRasio(int $kejadian, int $manhour): ?float
    {
        if ($manhour <= 0) {
            return null;
        }

        return round($kejadian * self::FAKTOR / $manhour, 2);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}