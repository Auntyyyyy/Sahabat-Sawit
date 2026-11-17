@extends('admin.layouts.k3')

@php
    // Form ini dipakai untuk Tambah dan Edit. Bedanya: data sudah ada di database atau belum.
    $isEdit = $statistik->exists;

    // [nama kolom, label, keterangan singkat]
    $kolom = [
        ['fatality',           'Fatality',           'Kasus meninggal dunia'],
        ['lost_time',          'Lost Time',          'Cedera dengan hari kerja hilang'],
        ['restricted_work',    'Restricted Work',    'Pekerjaan dibatasi'],
        ['medical_treatment',  'Medical Treatment',  'Perlu perawatan medis'],
        ['first_aid',          'First Aid',          'Cukup pertolongan pertama'],
        ['hari_hilang',        'Hari Hilang',        'Total hari kerja yang hilang'],
        ['kerusakan_properti', 'Kerusakan Properti', 'Jumlah kejadian'],
        ['insiden_lingkungan', 'Insiden Lingkungan', 'Jumlah kejadian'],
    ];
@endphp

@section('title', $isEdit ? 'Edit Rekap' : 'Tambah Rekap')
@section('page_title', $isEdit ? 'Edit Rekap Bulanan' : 'Tambah Rekap Bulanan')

@section('content')

    <div class="k3-card" style="max-width: 860px;">

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h2 class="k3-card-title" style="font-size:1.25rem">{{ $isEdit ? 'Edit Rekap' : 'Tambah Rekap' }}</h2>
                <p class="k3-card-sub mb-0">Satu rekap untuk satu bulan. Isi 0 kalau tidak ada kejadian.</p>
            </div>
            <a href="{{ route('k3.statistik.index', ['tahun' => old('tahun', $statistik->tahun)]) }}" class="k3-btn k3-btn-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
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

        <form action="{{ $isEdit ? route('k3.statistik.update', $statistik) : route('k3.statistik.store') }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="k3-label" for="tahun">Tahun</label>
                    <input type="number" name="tahun" id="tahun" class="form-control" min="2000" max="2100"
                           value="{{ old('tahun', $statistik->tahun) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="k3-label" for="bulan">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select" required>
                        @foreach (\App\Models\K3Statistik::NAMA_BULAN as $num => $nama)
                            <option value="{{ $num }}" @selected((int) old('bulan', $statistik->bulan) === $num)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="k3-label" for="manhour">Jam Kerja (Manhour)</label>
                    <input type="number" name="manhour" id="manhour" class="form-control" min="0"
                           value="{{ old('manhour', $statistik->manhour) }}" placeholder="Total jam kerja bulan ini" required>
                    <div class="form-text">Isi 0 kalau belum ada datanya. LTI FR dan LTI SR baru bisa dihitung kalau jam kerja diisi.</div>
                </div>
            </div>

            <h3 class="k3-card-title mb-1">Jumlah Kejadian</h3>
            <p class="k3-card-sub">Kosongkan kolom yang tidak ada kejadiannya, otomatis dianggap 0.</p>

            <div class="row g-3 mb-3">
                @foreach ($kolom as [$nama, $label, $bantuan])
                    <div class="col-md-3 col-6">
                        <label class="k3-label" for="{{ $nama }}">{{ $label }}</label>
                        <input type="number" name="{{ $nama }}" id="{{ $nama }}" class="form-control" min="0"
                               value="{{ old($nama, $statistik->{$nama} ?? 0) }}">
                        <div class="form-text">{{ $bantuan }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mb-4">
                <label class="k3-label" for="catatan">Catatan (opsional)</label>
                <textarea name="catatan" id="catatan" rows="3" maxlength="1000" class="form-control"
                          placeholder="Catatan atau penjelasan singkat untuk bulan ini">{{ old('catatan', $statistik->catatan) }}</textarea>
                <div class="form-text">Isi dengan keterangan umum saja, tanpa nama orang.</div>
            </div>

            <button type="submit" class="k3-btn k3-btn-red">
                <i class="bi bi-check-circle"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Rekap' }}
            </button>
        </form>

    </div>

@endsection