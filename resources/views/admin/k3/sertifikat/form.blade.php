@extends('admin.layouts.k3')

@php
    // Form ini dipakai untuk Tambah dan Edit. Bedanya: data sudah ada di database atau belum.
    $isEdit = $sertifikat->exists;
@endphp

@section('title', $isEdit ? 'Edit Sertifikat' : 'Tambah Sertifikat')
@section('page_title', $isEdit ? 'Edit Sertifikat' : 'Tambah Sertifikat')

@section('content')

    <div class="k3-card" style="max-width: 820px;">

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h2 class="k3-card-title" style="font-size:1.25rem">{{ $isEdit ? 'Edit Sertifikat' : 'Tambah Sertifikat' }}</h2>
                <p class="k3-card-sub mb-0">Simpan data sertifikat dan pantau masa berlakunya.</p>
            </div>
            <a href="{{ route('k3.sertifikat.index') }}" class="k3-btn k3-btn-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="alert alert-secondary d-flex gap-2 small" role="note">
            <i class="bi bi-shield-lock"></i>
            <div>
                Berkas sertifikat disimpan secara <strong>privat</strong>. Hanya petugas K3 yang sudah login
                yang bisa membukanya, tidak bisa lewat alamat langsung.
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $isEdit ? route('k3.sertifikat.update', $sertifikat) : route('k3.sertifikat.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="k3-label" for="nama">Nama Sertifikat</label>
                    <input type="text" name="nama" id="nama" class="form-control"
                           value="{{ old('nama', $sertifikat->nama) }}"
                           placeholder="Contoh: Ahli K3 Umum / Sertifikat kelayakan forklift" required>
                </div>

                <div class="col-md-4">
                    <label class="k3-label" for="jenis">Jenis</label>
                    <select name="jenis" id="jenis" class="form-select" required>
                        @foreach (\App\Models\K3Sertifikat::JENIS as $kunci => $label)
                            <option value="{{ $kunci }}" @selected(old('jenis', $sertifikat->jenis) === $kunci)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="k3-label" for="pemilik">Pemilik / Objek (opsional)</label>
                    <input type="text" name="pemilik" id="pemilik" class="form-control"
                           value="{{ old('pemilik', $sertifikat->pemilik) }}"
                           placeholder="Nama pemegang, atau nama alat">
                    <div class="form-text">Untuk sertifikat alat, cukup tulis nama atau kode alatnya.</div>
                </div>

                <div class="col-md-6">
                    <label class="k3-label" for="nomor">Nomor Sertifikat (opsional)</label>
                    <input type="text" name="nomor" id="nomor" class="form-control"
                           value="{{ old('nomor', $sertifikat->nomor) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="k3-label" for="penerbit">Lembaga Penerbit (opsional)</label>
                <input type="text" name="penerbit" id="penerbit" class="form-control"
                       value="{{ old('penerbit', $sertifikat->penerbit) }}" placeholder="Contoh: Kementerian atau lembaga sertifikasi">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="k3-label" for="tanggal_terbit">Tanggal Terbit (opsional)</label>
                    <input type="date" name="tanggal_terbit" id="tanggal_terbit" class="form-control"
                           value="{{ old('tanggal_terbit', $sertifikat->tanggal_terbit?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                    <label class="k3-label" for="tanggal_kedaluwarsa">Berlaku Sampai</label>
                    <input type="date" name="tanggal_kedaluwarsa" id="tanggal_kedaluwarsa" class="form-control"
                           value="{{ old('tanggal_kedaluwarsa', $sertifikat->tanggal_kedaluwarsa?->format('Y-m-d')) }}">
                    <div class="form-text">
                        Kosongkan kalau sertifikat tidak punya masa berlaku. Status Aktif, Waspada (60 hari),
                        Kritis (30 hari), dan Kedaluwarsa dihitung otomatis dari tanggal ini.
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="k3-label" for="file">Berkas Sertifikat (opsional)</label>

                @if ($isEdit && $sertifikat->file)
                    <div class="mb-2">
                        <a href="{{ route('k3.sertifikat.berkas', $sertifikat) }}" target="_blank" rel="noopener"
                           class="k3-pill pill-navy text-decoration-none">
                            <i class="bi bi-file-earmark-text"></i> Buka berkas saat ini
                        </a>
                    </div>
                @endif

                <input type="file" name="file" id="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text">
                    PDF, JPG, atau PNG, maksimal 10 MB.
                    @if ($isEdit) Biarkan kosong kalau tidak ingin mengganti berkas. @endif
                </div>
            </div>

            <div class="mb-4">
                <label class="k3-label" for="keterangan">Keterangan (opsional)</label>
                <textarea name="keterangan" id="keterangan" rows="3" maxlength="1000" class="form-control"
                          placeholder="Catatan tambahan">{{ old('keterangan', $sertifikat->keterangan) }}</textarea>
            </div>

            <button type="submit" class="k3-btn k3-btn-red">
                <i class="bi bi-check-circle"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Sertifikat' }}
            </button>
        </form>

    </div>

@endsection