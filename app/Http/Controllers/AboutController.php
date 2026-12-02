<?php

namespace App\Http\Controllers;

class AboutController extends Controller
{
    /**
     * Data anggota struktur organisasi — dipakai oleh method struktur().
     * Dipindahkan jadi property supaya bisa dipakai ulang tanpa duplikasi
     * kalau nanti dibutuhkan di tempat lain juga.
     */
protected function organisasiData(): array
    {
        // level: 0 = Komisaris | 1 = Direksi | 2 = Direktur | 3 = Manajer
        // Foto asli: tambahkan 'foto' => 'nama-file.jpg' (file di public/images/struktur/).
        // Anggota wanita: tambahkan 'jk' => 'p' (untuk siluet bawaan, selama foto belum ada).
        return [
            // Komisaris
            ['nama' => 'Chrystien',       'jabatan' => 'Komisaris', 'level' => 0],
            ['nama' => 'Rosida Mulyadi',  'jabatan' => 'Komisaris', 'level' => 0],
            ['nama' => 'Chandra Wiranto', 'jabatan' => 'Komisaris', 'level' => 0],
            ['nama' => 'Akam',            'jabatan' => 'Komisaris', 'level' => 0],

            // Direksi
            ['nama' => 'Siswaja Muljadi', 'jabatan' => 'Direktur Utama', 'level' => 1],
            ['nama' => 'Hendra Firman',   'jabatan' => 'Direktur', 'level' => 1],

            // Manajer
            ['nama' => 'Suparno',                  'jabatan' => 'Manajer Pabrik',              'level' => 3],
            ['nama' => 'Muhammad Yulianus',        'jabatan' => 'Manajer Sumber Daya Manusia', 'level' => 3],
            ['nama' => 'M. Andri Taufan Pakpahan', 'jabatan' => 'Manajer Akuntansi',           'level' => 3],
        ];
    }
    
    /**
     * Data sertifikasi — dipakai oleh method sertifikasi().
     */
    protected function sertifikasiData(): array
    {
        return [
            ['photo' => 'halal.jpeg', 'nama' => 'Halal',              'deskripsi' => 'Sertifikat Jaminan Produk Halal',                        'tahun' => null],
            ['photo' => 'ispo.jpeg',  'nama' => 'ISPO',                'deskripsi' => 'Indonesian Sustainable Palm Oil',                        'tahun' => null],
            ['photo' => 'tsi.jpeg',   'nama' => 'TSI',                 'deskripsi' => 'Traceability & Sustainability Index',                    'tahun' => null],
            ['photo' => 'kan.jpeg',   'nama' => 'KAN',                 'deskripsi' => 'Komite Akreditasi Nasional',                             'tahun' => null],
            // Isi 'tahun' (mis. '2026') kalau sertifikat punya masa berlaku
            // yang mau ditampilkan sebagai badge di pojok kanan atas foto.
            // tambahkan sertifikat lain di sini
        ];
    }

    /**
     * Sub-halaman: Profil Perusahaan
     * Route: GET /tentang  →  name('about')
     */
    public function profil()
    {
        return view('about.profil');
    }

    /**
     * Sub-halaman: Profil Manajemen (Struktur Organisasi)
     * Route: GET /tentang/struktur  →  name('about.struktur')
     */
    public function struktur()
    {
        $organisasi = $this->organisasiData();

        return view('about.struktur', compact('organisasi'));
    }

    /**
     * Sub-halaman: Nilai Perusahaan (Visi & Misi + Fasilitas Karyawan)
     * Route: GET /tentang/nilai  →  name('about.nilai')
     */
    public function nilai()
    {
        return view('about.nilai');
    }

    /**
     * Data penghargaan — dipakai oleh method sertifikasi() juga, ditampilkan
     * di section "Penghargaan" di bawah grid Sertifikasi.
     * CONTOH placeholder — ganti dengan penghargaan asli perusahaan.
     */
    protected function penghargaanData(): array
    {
        return [
            ['nama' => 'Kemitraan Usaha Besar dengan UMKM',        'deskripsi' => 'Partisipasi dalam kerja sama kemitraan usaha besar dengan UMKM Provinsi Riau Tahun 2026.',                                          'tahun' => '2026'],
            ['nama' => 'Kemitraan terbaik dengan UMK',             'deskripsi' => 'Penghargaan kemitraan terbaik periode Januari-Juni 2026 dalam mendukung pembiayaan legalitas koperasi disabilitas.',          'tahun' => '2026'],
            ['nama' => 'Sustainability Engagement Workshop',       'deskripsi' => 'Partisipasi dalam workshop keberlanjutan Mewah Group Indonesia untuk memperkuat komitmen terhadap praktik bisnis yang berkelanjutan.', 'tahun' => '2025'],
            // tambahkan penghargaan lain di sini
        ];
    }

    /**
     * Sub-halaman: Sertifikasi & Penghargaan
     * Route: GET /tentang/sertifikasi  →  name('about.sertifikasi')
     */
    public function sertifikasi()
    {
        $sertifikasi = $this->sertifikasiData();
        $penghargaan = $this->penghargaanData();

        return view('about.sertifikasi', compact('sertifikasi', 'penghargaan'));
    }
}