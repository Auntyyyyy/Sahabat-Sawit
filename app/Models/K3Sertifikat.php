<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class K3Sertifikat extends Model
{
    protected $table = 'k3_sertifikat';

    protected $fillable = [
        'nama',
        'jenis',
        'pemilik',
        'nomor',
        'penerbit',
        'tanggal_terbit',
        'tanggal_kedaluwarsa',
        'file',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_terbit'      => 'date',
        'tanggal_kedaluwarsa' => 'date',
    ];

    // Kunci disimpan di database, label dipakai di tampilan
    public const JENIS = [
        'perusahaan' => 'Perusahaan',
        'karyawan'   => 'Karyawan',
        'alat'       => 'Alat',
    ];

    public const STATUS = [
        'aktif'       => 'Aktif',
        'waspada'     => 'Waspada',
        'kritis'      => 'Kritis',
        'kedaluwarsa' => 'Kedaluwarsa',
        'tanpa_batas' => 'Tanpa batas',
    ];

    // Batas peringatan (hari sebelum tanggal kedaluwarsa). 60 hari = sama dengan dashboard.
    public const BATAS_WASPADA_HARI = 60;
    public const BATAS_KRITIS_HARI = 30;

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? (string) $this->jenis;
    }

    // aktif / waspada / kritis / kedaluwarsa / tanpa_batas (dihitung dengan tanggal WIB)
    public function getStatusBerlakuAttribute(): string
    {
        if (! $this->tanggal_kedaluwarsa) {
            return 'tanpa_batas';
        }

        $hari = now('Asia/Jakarta');
        $exp = $this->tanggal_kedaluwarsa->toDateString();

        if ($exp < $hari->toDateString()) {
            return 'kedaluwarsa';
        }
        if ($exp <= $hari->copy()->addDays(self::BATAS_KRITIS_HARI)->toDateString()) {
            return 'kritis';
        }
        if ($exp <= $hari->copy()->addDays(self::BATAS_WASPADA_HARI)->toDateString()) {
            return 'waspada';
        }

        return 'aktif';
    }

    // Selisih hari dari hari ini sampai tanggal kedaluwarsa (negatif = sudah lewat). Null kalau tanpa batas.
    public function getSisaHariAttribute(): ?int
    {
        if (! $this->tanggal_kedaluwarsa) {
            return null;
        }

        $hari = now('Asia/Jakarta')->toDateString();

        return (int) round((strtotime($this->tanggal_kedaluwarsa->toDateString() . ' UTC') - strtotime($hari . ' UTC')) / 86400);
    }

    // Filter menurut status masa berlaku (sama dengan perhitungan getStatusBerlakuAttribute)
    public function scopeMasaBerlaku(Builder $query, string $status): Builder
    {
        $hari = now('Asia/Jakarta');
        $hariIni = $hari->toDateString();
        $batasKritis = $hari->copy()->addDays(self::BATAS_KRITIS_HARI)->toDateString();
        $batasWaspada = $hari->copy()->addDays(self::BATAS_WASPADA_HARI)->toDateString();

        return match ($status) {
            'tanpa_batas' => $query->whereNull('tanggal_kedaluwarsa'),
            'kedaluwarsa' => $query->whereDate('tanggal_kedaluwarsa', '<', $hariIni),
            'kritis'      => $query->whereDate('tanggal_kedaluwarsa', '>=', $hariIni)
                                   ->whereDate('tanggal_kedaluwarsa', '<=', $batasKritis),
            'waspada'     => $query->whereDate('tanggal_kedaluwarsa', '>', $batasKritis)
                                   ->whereDate('tanggal_kedaluwarsa', '<=', $batasWaspada),
            'aktif'       => $query->whereDate('tanggal_kedaluwarsa', '>', $batasWaspada),
            default       => $query,
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}