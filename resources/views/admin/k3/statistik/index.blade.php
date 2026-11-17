@extends('admin.layouts.k3')

@section('title', 'Statistik')
@section('page_title', 'Statistik Performansi K3L')

@push('styles')
<style>
    .pill-green{ background:rgba(25,135,84,.12); color:#146c43; }

    /* Grafik batang sederhana (tanpa pustaka JavaScript) */
    .k3-chart{ display:flex; align-items:flex-end; gap:8px; }
    .k3-chart-col{ flex:1; display:flex; flex-direction:column; align-items:center; min-width:0; }
    .k3-chart-val{ font-size:.72rem; font-weight:700; color:var(--k3-navy); height:16px; }
    .k3-chart-track{
        width:100%; height:150px; display:flex; align-items:flex-end; justify-content:center;
        border-bottom:1px solid #D5DAE5;
    }
    .k3-chart-bar{
        width:100%; max-width:34px; display:flex; flex-direction:column;
        border-radius:6px 6px 0 0; overflow:hidden; min-height:3px;
    }
    .k3-chart-lain{ background:var(--k3-navy); }
    .k3-chart-lti{ background:var(--k3-red); }
    .k3-chart-lab{ font-size:.7rem; color:var(--k3-muted); margin-top:6px; }
    .k3-legend{ display:inline-block; width:10px; height:10px; border-radius:3px; margin-right:6px; }

    .k3-stat-table th, .k3-stat-table td{ font-size:.8rem; white-space:nowrap; }
    .k3-stat-table tfoot td{ font-weight:700; background:#F3F5F9; }
</style>
@endpush

@php
    $namaPendek = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
                   7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

    $fmt   = fn ($n) => number_format((int) $n, 0, ',', '.');
    $rasio = fn ($v) => $v === null ? '-' : number_format($v, 2, ',', '.');

    // Data grafik: total insiden per bulan, dibagi bagian LTI (fatality + lost time) dan insiden lain
    $dataGrafik = [];
    $maks = 0;
    foreach ($bulanData as $b => $r) {
        $total = $r ? ($r->fatality + $r->lost_time + $r->restricted_work + $r->medical_treatment + $r->first_aid) : 0;
        $lti = $r ? $r->jumlah_lti : 0;
        $dataGrafik[$b] = ['total' => $total, 'lti' => $lti, 'lain' => $total - $lti];
        $maks = max($maks, $total);
    }
@endphp

@section('content')

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    {{-- ===== RINGKASAN SETAHUN (YTD) ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Jam Kerja {{ $tahun }}</div>
                <div class="k3-kpi-value" style="font-size:1.8rem">{{ $fmt($ytd['manhour']) }}</div>
                <div class="small text-muted mt-1">{{ $ytd['bulan_terisi'] }} dari 12 bulan terisi</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Kasus LTI {{ $tahun }}</div>
                <div class="k3-kpi-value" style="font-size:1.8rem; {{ $ytd['lti'] > 0 ? 'color:var(--k3-red)' : '' }}">{{ $fmt($ytd['lti']) }}</div>
                <div class="small text-muted mt-1">fatality + lost time</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">LTI FR {{ $tahun }}</div>
                <div class="k3-kpi-value" style="font-size:1.8rem">{{ $rasio($ytd['lti_fr']) }}</div>
                <div class="small text-muted mt-1">frekuensi</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">LTI SR {{ $tahun }}</div>
                <div class="k3-kpi-value" style="font-size:1.8rem">{{ $rasio($ytd['lti_sr']) }}</div>
                <div class="small text-muted mt-1">keparahan</div>
            </div>
        </div>
        <div class="col-12 col-xl">
            <div class="k3-card">
                <div class="k3-kpi-label">Jam Kerja Aman</div>
                <div class="k3-kpi-value" style="font-size:1.8rem; color:#146c43">{{ $fmt($jamAman) }}</div>
                <div class="small text-muted mt-1">
                    @if ($terakhirLti)
                        sejak LTI terakhir ({{ $terakhirLti->nama_bulan }} {{ $terakhirLti->tahun }})
                    @else
                        belum ada LTI tercatat, dihitung dari seluruh data
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== GRAFIK ===== --}}
    <div class="k3-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
            <div>
                <h2 class="k3-card-title">Jumlah Insiden per Bulan {{ $tahun }}</h2>
                <p class="k3-card-sub mb-0">Seluruh jenis insiden (fatality, lost time, restricted work, medical treatment, first aid).</p>
            </div>
            <div class="small">
                <span class="me-3"><span class="k3-legend" style="background:var(--k3-red)"></span>Kasus LTI</span>
                <span><span class="k3-legend" style="background:var(--k3-navy)"></span>Insiden lain</span>
            </div>
        </div>

        <div class="k3-chart">
            @foreach ($dataGrafik as $b => $g)
                <div class="k3-chart-col">
                    <div class="k3-chart-val">{{ $g['total'] > 0 ? $g['total'] : '' }}</div>
                    <div class="k3-chart-track">
                        @if ($g['total'] > 0)
                            <div class="k3-chart-bar" style="height: {{ round($g['total'] / $maks * 100) }}%">
                                <div class="k3-chart-lain" style="flex: {{ $g['lain'] }} 1 0%"></div>
                                <div class="k3-chart-lti" style="flex: {{ $g['lti'] }} 1 0%"></div>
                            </div>
                        @endif
                    </div>
                    <div class="k3-chart-lab">{{ $namaPendek[$b] }}</div>
                </div>
            @endforeach
        </div>

        @if ($maks === 0)
            <div class="text-center text-muted small mt-3">Belum ada insiden tercatat untuk tahun {{ $tahun }}.</div>
        @endif
    </div>

    {{-- ===== TABEL REKAP ===== --}}
    <div class="k3-card">

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h2 class="k3-card-title" style="font-size:1.25rem">Rekap Bulanan {{ $tahun }}</h2>
                <p class="k3-card-sub mb-0">Jam kerja dan jumlah insiden tiap bulan. Angka LTI FR dan LTI SR dihitung otomatis.</p>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-end">
                <form method="GET" action="{{ route('k3.statistik.index') }}" class="d-flex gap-2 align-items-end">
                    <div>
                        <label class="k3-label" for="tahun">Tahun</label>
                        <select name="tahun" id="tahun" class="form-select" onchange="this.form.submit()">
                            @foreach ($tahunList as $th)
                                <option value="{{ $th }}" @selected((int) $th === (int) $tahun)>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <noscript><button type="submit" class="k3-btn k3-btn-outline">Tampilkan</button></noscript>
                </form>

                <a href="{{ route('k3.statistik.create', ['tahun' => $tahun]) }}" class="k3-btn k3-btn-red">
                    <i class="bi bi-plus-lg"></i> Tambah Rekap
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table k3-table k3-stat-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th class="text-end">Jam Kerja</th>
                        <th class="text-end">Fatality</th>
                        <th class="text-end">Lost Time</th>
                        <th class="text-end">Restricted</th>
                        <th class="text-end">Medical</th>
                        <th class="text-end">First Aid</th>
                        <th class="text-end">Hari Hilang</th>
                        <th class="text-end">Properti</th>
                        <th class="text-end">Lingkungan</th>
                        <th class="text-end">LTI FR</th>
                        <th class="text-end">LTI SR</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bulanData as $b => $r)
                        <tr>
                            <td class="fw-semibold" style="color:var(--k3-navy)">
                                {{ \App\Models\K3Statistik::NAMA_BULAN[$b] }}
                                @if ($r && $r->catatan)
                                    <i class="bi bi-chat-left-text text-muted ms-1" title="{{ $r->catatan }}"></i>
                                @endif
                            </td>

                            @if ($r)
                                <td class="text-end">{{ $fmt($r->manhour) }}</td>
                                <td class="text-end">{{ $r->fatality }}</td>
                                <td class="text-end">{{ $r->lost_time }}</td>
                                <td class="text-end">{{ $r->restricted_work }}</td>
                                <td class="text-end">{{ $r->medical_treatment }}</td>
                                <td class="text-end">{{ $r->first_aid }}</td>
                                <td class="text-end">{{ $r->hari_hilang }}</td>
                                <td class="text-end">{{ $r->kerusakan_properti }}</td>
                                <td class="text-end">{{ $r->insiden_lingkungan }}</td>
                                <td class="text-end">{{ $rasio($r->lti_fr) }}</td>
                                <td class="text-end">{{ $rasio($r->lti_sr) }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('k3.statistik.edit', $r) }}" class="k3-btn k3-btn-outline k3-btn-icon" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('k3.statistik.destroy', $r) }}" method="POST"
                                              onsubmit="return confirm('Hapus rekap bulan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="k3-btn k3-btn-icon k3-btn-red" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @else
                                <td colspan="11" class="text-muted">Belum diisi</td>
                                <td class="text-center">
                                    <a href="{{ route('k3.statistik.create', ['tahun' => $tahun, 'bulan' => $b]) }}" class="k3-btn k3-btn-outline">
                                        <i class="bi bi-plus-lg"></i> Isi
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total {{ $tahun }}</td>
                        <td class="text-end">{{ $fmt($ytd['manhour']) }}</td>
                        <td class="text-end">{{ $ytd['fatality'] }}</td>
                        <td class="text-end">{{ $ytd['lost_time'] }}</td>
                        <td class="text-end">{{ $ytd['restricted_work'] }}</td>
                        <td class="text-end">{{ $ytd['medical_treatment'] }}</td>
                        <td class="text-end">{{ $ytd['first_aid'] }}</td>
                        <td class="text-end">{{ $ytd['hari_hilang'] }}</td>
                        <td class="text-end">{{ $ytd['kerusakan_properti'] }}</td>
                        <td class="text-end">{{ $ytd['insiden_lingkungan'] }}</td>
                        <td class="text-end">{{ $rasio($ytd['lti_fr']) }}</td>
                        <td class="text-end">{{ $rasio($ytd['lti_sr']) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="small text-muted mt-3">
            <strong>Cara menghitung:</strong> LTI = fatality + lost time.
            LTI FR = LTI &times; {{ $fmt(\App\Models\K3Statistik::FAKTOR) }} &divide; jam kerja.
            LTI SR = hari hilang &times; {{ $fmt(\App\Models\K3Statistik::FAKTOR) }} &divide; jam kerja.
            Tampil "-" kalau jam kerja bulan itu belum diisi.
        </div>

    </div>

@endsection