@extends('admin.layouts.k3')

@section('title', 'Sertifikat')
@section('page_title', 'Sertifikat')

@push('styles')
<style>
    .pill-green{ background:rgba(25,135,84,.12); color:#146c43; }
    .pill-amber{ background:rgba(217,119,6,.14); color:#92400e; }
    .pill-darkred{ background:var(--k3-red); color:#fff; }
</style>
@endpush

@php
    $adaFilter = request('jenis') || request('status') || request('q');

    // Warna label
    $kelasStatus = [
        'aktif'       => 'pill-green',
        'waspada'     => 'pill-amber',
        'kritis'      => 'pill-red',
        'kedaluwarsa' => 'pill-darkred',
        'tanpa_batas' => 'pill-black',
    ];
    $kelasJenis = ['perusahaan' => 'pill-navy', 'karyawan' => 'pill-black', 'alat' => 'pill-amber'];
@endphp

@section('content')

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    {{-- ===== RINGKASAN ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Total Sertifikat</div>
                <div class="k3-kpi-value">{{ $ringkasan['total'] }}</div>
                <div class="small text-muted mt-1">{{ $ringkasan['tanpa_batas'] }} tanpa masa berlaku</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Aktif</div>
                <div class="k3-kpi-value" style="color:#146c43">{{ $ringkasan['aktif'] }}</div>
                <div class="small text-muted mt-1">lebih dari 60 hari</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Waspada</div>
                <div class="k3-kpi-value" style="color:#92400e">{{ $ringkasan['waspada'] }}</div>
                <div class="small text-muted mt-1">31 sampai 60 hari lagi</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Kritis</div>
                <div class="k3-kpi-value" style="color:var(--k3-red)">{{ $ringkasan['kritis'] }}</div>
                <div class="small text-muted mt-1">30 hari atau kurang</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Kedaluwarsa</div>
                <div class="k3-kpi-value" style="color:var(--k3-red)">{{ $ringkasan['kedaluwarsa'] }}</div>
                <div class="small text-muted mt-1">sudah lewat</div>
            </div>
        </div>
    </div>

    <div class="k3-card">

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h2 class="k3-card-title" style="font-size:1.25rem">Arsip Sertifikat</h2>
                <p class="k3-card-sub mb-0">Sertifikat milik perusahaan, karyawan, dan alat beserta masa berlakunya. Yang paling cepat habis tampil paling atas.</p>
            </div>
            <a href="{{ route('k3.sertifikat.create') }}" class="k3-btn k3-btn-red">
                <i class="bi bi-plus-lg"></i> Tambah Sertifikat
            </a>
        </div>

        {{-- ===== FILTER ===== --}}
        <form method="GET" action="{{ route('k3.sertifikat.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-3">
                <label class="k3-label" for="jenis">Jenis</label>
                <select name="jenis" id="jenis" class="form-select">
                    <option value="">Semua</option>
                    @foreach (\App\Models\K3Sertifikat::JENIS as $kunci => $label)
                        <option value="{{ $kunci }}" @selected(request('jenis') === $kunci)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="k3-label" for="status">Masa Berlaku</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach (\App\Models\K3Sertifikat::STATUS as $kunci => $label)
                        <option value="{{ $kunci }}" @selected(request('status') === $kunci)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="k3-label" for="q">Cari</label>
                <input type="text" name="q" id="q" class="form-control" value="{{ request('q') }}" placeholder="Nama / pemilik / nomor / penerbit">
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="k3-btn k3-btn-red flex-grow-1 justify-content-center">
                    <i class="bi bi-funnel"></i> Terapkan
                </button>
                @if ($adaFilter)
                    <a href="{{ route('k3.sertifikat.index') }}" class="k3-btn k3-btn-outline k3-btn-icon" title="Reset filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        {{-- ===== TABEL ===== --}}
        <div class="table-responsive">
            <table class="table k3-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:55px">No.</th>
                        <th>Sertifikat</th>
                        <th style="width:110px">Jenis</th>
                        <th>Pemilik / Objek</th>
                        <th>Penerbit</th>
                        <th style="width:170px">Berlaku Sampai</th>
                        <th style="width:130px">Status</th>
                        <th class="text-center" style="width:70px">Berkas</th>
                        <th class="text-center" style="width:100px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sertifikats as $s)
                        @php
                            $sisa = $s->sisa_hari;
                            $status = $s->status_berlaku;
                        @endphp
                        <tr>
                            <td>{{ $sertifikats->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold" style="color:var(--k3-navy)">{{ $s->nama }}</div>
                                @if ($s->nomor)
                                    <div class="small text-muted">No. {{ $s->nomor }}</div>
                                @endif
                            </td>
                            <td><span class="k3-pill {{ $kelasJenis[$s->jenis] ?? 'pill-black' }}">{{ $s->jenis_label }}</span></td>
                            <td>{{ $s->pemilik ?: '-' }}</td>
                            <td>{{ $s->penerbit ?: '-' }}</td>
                            <td>
                                @if ($s->tanggal_kedaluwarsa)
                                    {{ $s->tanggal_kedaluwarsa->format('d/m/Y') }}
                                    <div class="small text-muted">
                                        @if ($sisa >= 0)
                                            {{ $sisa }} hari lagi
                                        @else
                                            lewat {{ abs($sisa) }} hari
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="k3-pill {{ $kelasStatus[$status] ?? 'pill-black' }}">{{ \App\Models\K3Sertifikat::STATUS[$status] }}</span></td>
                            <td class="text-center">
                                @if ($s->file)
                                    <a href="{{ route('k3.sertifikat.berkas', $s) }}" target="_blank" rel="noopener"
                                       class="k3-btn k3-btn-outline k3-btn-icon" title="Buka berkas">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('k3.sertifikat.edit', $s) }}" class="k3-btn k3-btn-outline k3-btn-icon" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('k3.sertifikat.destroy', $s) }}" method="POST"
                                          onsubmit="return confirm('Hapus sertifikat ini beserta berkasnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="k3-btn k3-btn-icon k3-btn-red" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-award fs-2 d-block mb-2"></i>
                                @if ($adaFilter)
                                    Tidak ada sertifikat yang cocok dengan filter.
                                @else
                                    Belum ada sertifikat. Klik <strong>Tambah Sertifikat</strong> untuk mulai.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sertifikats->hasPages())
            <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $sertifikats->firstItem() }} - {{ $sertifikats->lastItem() }} dari {{ $sertifikats->total() }} sertifikat
                </div>
                {{ $sertifikats->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection