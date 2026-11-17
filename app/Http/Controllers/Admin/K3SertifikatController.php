<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\K3Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class K3SertifikatController extends Controller
{
    // Berkas sertifikat disimpan di penyimpanan PRIVAT (disk "local"), bukan folder publik.
    // Berkas hanya bisa dibuka lewat route berkas() di bawah, yang dilindungi login petugas K3.
    private const DISK = 'local';

    // Daftar sertifikat — GET /k3/sertifikat
    public function index(Request $request): View
    {
        $query = K3Sertifikat::query();

        if ($request->filled('jenis') && array_key_exists($request->input('jenis'), K3Sertifikat::JENIS)) {
            $query->where('jenis', $request->input('jenis'));
        }

        if ($request->filled('status') && array_key_exists($request->input('status'), K3Sertifikat::STATUS)) {
            $query->masaBerlaku($request->input('status'));
        }

        if ($request->filled('q')) {
            $kata = '%' . $request->input('q') . '%';
            $query->where(function ($w) use ($kata) {
                $w->where('nama', 'like', $kata)
                    ->orWhere('pemilik', 'like', $kata)
                    ->orWhere('nomor', 'like', $kata)
                    ->orWhere('penerbit', 'like', $kata);
            });
        }

        // Yang paling cepat habis (atau sudah lewat) di atas, yang tanpa masa berlaku di bawah
        $sertifikats = $query
            ->orderByRaw('tanggal_kedaluwarsa IS NULL')
            ->orderBy('tanggal_kedaluwarsa')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan dari seluruh data
        $ringkasan = [
            'total'       => K3Sertifikat::count(),
            'aktif'       => K3Sertifikat::masaBerlaku('aktif')->count(),
            'waspada'     => K3Sertifikat::masaBerlaku('waspada')->count(),
            'kritis'      => K3Sertifikat::masaBerlaku('kritis')->count(),
            'kedaluwarsa' => K3Sertifikat::masaBerlaku('kedaluwarsa')->count(),
            'tanpa_batas' => K3Sertifikat::masaBerlaku('tanpa_batas')->count(),
        ];

        return view('admin.k3.sertifikat.index', compact('sertifikats', 'ringkasan'));
    }

    // Form tambah — GET /k3/sertifikat/create
    public function create(): View
    {
        $sertifikat = new K3Sertifikat(['jenis' => 'karyawan']);

        return view('admin.k3.sertifikat.form', compact('sertifikat'));
    }

    // Simpan sertifikat baru — POST /k3/sertifikat
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        unset($data['file']);
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('k3/sertifikat', self::DISK);
        }

        $data['user_id'] = auth()->id();

        K3Sertifikat::create($data);

        return redirect()->route('k3.sertifikat.index')->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    // Form edit — GET /k3/sertifikat/{sertifikat}/edit
    public function edit(K3Sertifikat $sertifikat): View
    {
        return view('admin.k3.sertifikat.form', compact('sertifikat'));
    }

    // Simpan perubahan — PUT /k3/sertifikat/{sertifikat}
    public function update(Request $request, K3Sertifikat $sertifikat): RedirectResponse
    {
        $data = $this->validateData($request);

        unset($data['file']);
        if ($request->hasFile('file')) {
            // Berkas lama dihapus supaya tidak menumpuk di server
            if ($sertifikat->file) {
                Storage::disk(self::DISK)->delete($sertifikat->file);
            }
            $data['file'] = $request->file('file')->store('k3/sertifikat', self::DISK);
        }

        $sertifikat->update($data);

        return redirect()->route('k3.sertifikat.index')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    // Hapus beserta berkasnya — DELETE /k3/sertifikat/{sertifikat}
    public function destroy(K3Sertifikat $sertifikat): RedirectResponse
    {
        if ($sertifikat->file) {
            Storage::disk(self::DISK)->delete($sertifikat->file);
        }

        $sertifikat->delete();

        return redirect()->route('k3.sertifikat.index')->with('success', 'Sertifikat berhasil dihapus.');
    }

    // Buka berkas sertifikat (hanya untuk petugas K3 yang login) — GET /k3/sertifikat/{sertifikat}/berkas
    public function berkas(K3Sertifikat $sertifikat): StreamedResponse
    {
        abort_unless($sertifikat->file && Storage::disk(self::DISK)->exists($sertifikat->file), 404);

        return Storage::disk(self::DISK)->response($sertifikat->file);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama'                => ['required', 'string', 'max:255'],
            'jenis'               => ['required', Rule::in(array_keys(K3Sertifikat::JENIS))],
            'pemilik'             => ['nullable', 'string', 'max:255'],
            'nomor'               => ['nullable', 'string', 'max:100'],
            'penerbit'            => ['nullable', 'string', 'max:255'],
            'tanggal_terbit'      => ['nullable', 'date'],
            'tanggal_kedaluwarsa' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'file'                => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'keterangan'          => ['nullable', 'string', 'max:1000'],
        ], [
            'tanggal_kedaluwarsa.after_or_equal' => 'Tanggal berlaku sampai tidak boleh sebelum tanggal terbit.',
            'file.mimes'                         => 'Berkas harus berformat PDF, JPG, atau PNG.',
            'file.max'                           => 'Ukuran berkas maksimal 10 MB.',
        ]);
    }
}