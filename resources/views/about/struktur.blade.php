@extends('layouts.app')

@section('title', 'Profil Manajemen — PT Sahabat Sawit')

@section('content')
@include('about._style')

{{--
    Struktur organisasi: hanya empat tingkat, ditampilkan sebagai baris bertingkat.
      level 0 = Komisaris | level 1 = Direksi | level 2 = Direktur | level 3 = Manajer
    Anggota dengan level lain (mis. 4 atau 5) diabaikan di halaman ini.

    - Foto belum ada  : tampil siluet (pria / wanita berambut sanggul).
    - Penanda wanita  : tambahkan 'jk' => 'p' pada anggota di AboutController (tanpa 'jk' dianggap pria).
    - Foto asli       : tambahkan 'foto' => 'nama-file.jpg' (file di public/images/struktur/), otomatis menggantikan siluet.
--}}
@php
    $orgLevelLabels = [
        0 => 'Komisaris',
        1 => 'Direksi',
        2 => 'Direktur',
        3 => 'Manajer',
    ];

    $orgLevels = collect($organisasi)
        ->whereIn('level', array_keys($orgLevelLabels))
        ->groupBy('level')
        ->sortKeys();

    // Dua bagian halaman: Komisaris, Direksi, dan Direktur (gelap); Manajer (terang, sebagai jeda)
    $bagian = [
        ['id' => 'struktur-organisasi', 'chip' => 'Komisaris & Direksi', 'class' => 'ab-sec so-top',     'levels' => $orgLevels->only([0, 1, 2])],
        ['id' => 'manajer',             'chip' => 'Manajer',             'class' => 'so-band so-light',  'levels' => $orgLevels->only([3])],
    ];

    // Chip lompat hanya untuk bagian yang benar-benar berisi
    $jump = collect($bagian)->filter(fn ($b) => $b['levels']->isNotEmpty())->values();
@endphp

<style>
    /* Struktur organisasi — baris bertingkat. Class berawalan "so-". */

    /* Sprite siluet (disembunyikan, dipakai lewat <use>) */
    .so-sprite { position: absolute; width: 0; height: 0; overflow: hidden; }

    .so-band { --so-gutter: max(clamp(1.25rem, 5vw, 3.5rem), calc((100vw - 80rem) / 2)); padding: clamp(3rem, 7vh, 4.5rem) var(--so-gutter); scroll-margin-top: calc(var(--nav-h) + var(--tabs-h)); }
    .so-light { background: #f2f4ec; color: #16321f; }

    /* Satu baris = satu tingkat: judul tingkat di kiri, kartu orang di kanan */
    .so-rows { margin-top: clamp(2rem, 5vh, 3rem); }
    .so-band .so-rows { margin-top: 0; }
    .so-row { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem 3rem; padding: clamp(1.75rem, 4vh, 2.5rem) 0; border-top: 1px solid rgba(242,244,236,.14); }
    .so-light .so-row { border-top-color: rgba(22,50,31,.18); }
    @media (min-width: 900px) { .so-row { grid-template-columns: minmax(0, 3fr) minmax(0, 9fr); } }

    .so-tier { margin: 0; font-size: clamp(1.4rem, 2.4vw, 1.9rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
    .so-tier::before { content: ''; display: block; width: 2rem; height: 3px; margin-bottom: .8rem; background: #e3a72f; }
    .so-count { display: block; margin-top: .45rem; font-size: .9rem; font-weight: 500; letter-spacing: 0; color: rgba(242,244,236,.55); }
    .so-light .so-count { color: rgba(22,50,31,.6); }

    /* Kartu orang: foto/siluet di atas, nama dan jabatan di bawah */
    .so-cards { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(9.5rem, 13rem)); gap: 1.75rem 1.25rem; }
    .so-card { min-width: 0; }
    .so-av { position: relative; display: block; aspect-ratio: 4 / 5; overflow: hidden; border-radius: .5rem; background: linear-gradient(160deg, #3a6b47, #1d4129); }
    .so-av svg, .so-av img { position: absolute; inset: 0; display: block; width: 100%; height: 100%; }
    .so-av img { object-fit: cover; }
    .so-name { margin: .8rem 0 0; font-size: 1.02rem; font-weight: 700; letter-spacing: -.02em; line-height: 1.25; overflow-wrap: break-word; }
    .so-role { margin: .25rem 0 0; font-size: .88rem; line-height: 1.35; color: #e3a72f; overflow-wrap: break-word; }
    .so-light .so-role { color: #2f5a3a; }

    @media (hover: hover) and (prefers-reduced-motion: no-preference) {
        .so-card { transition: transform .25s ease; }
        .so-card:hover { transform: translateY(-4px); }
    }
</style>

{{-- Siluet pria & wanita berambut sanggul (placeholder foto) --}}
<svg class="so-sprite" aria-hidden="true" focusable="false">
    <symbol id="so-pria" viewBox="0 0 100 100">
        <path d="M14 100c0-22 15-34 36-34s36 12 36 34z" style="fill:#8fb09a"/>
        <circle cx="50" cy="38" r="17" style="fill:#d6e2d9"/>
        <path d="M33 36c-1-13 7-21 17-21s18 8 17 21c-3-7-9-10-17-10s-14 3-17 10z" style="fill:#14291a"/>
    </symbol>
    <symbol id="so-wanita" viewBox="0 0 100 100">
        <path d="M14 100c0-22 15-34 36-34s36 12 36 34z" style="fill:#8fb09a"/>
        <circle cx="50" cy="40" r="16" style="fill:#d6e2d9"/>
        <circle cx="50" cy="15" r="9" style="fill:#14291a"/>
        <path d="M33 40c-2-14 6-22 17-22s19 8 17 22c-2-8-8-13-17-13s-15 5-17 13z" style="fill:#14291a"/>
    </symbol>
</svg>

<div class="ab">

    @include('about._hero', [
        'title' => 'Profil Manajemen',
        'lead'  => 'Mengenal Jajaran Manajemen yang Menjadi Penggerak Perusahaan',
        'crumb' => 'Profil Manajemen',
    ])

    @foreach($bagian as $b)
        @if($b['levels']->isEmpty() && !$loop->first) @continue @endif

        <section class="{{ $b['class'] }}" id="{{ $b['id'] }}">
            @if($loop->first)
                <p class="ab-label">Tim kami</p>
                <h2 class="ab-h2">Struktur Organisasi</h2>
                <p class="ab-p">
                    Dipimpin oleh tim profesional yang berpengalaman di industri kelapa sawit,
                    berkomitmen menjalankan perusahaan secara transparan dan bertanggung jawab.
                </p>

                @if($jump->count() > 1)
                    <nav class="ab-jump" aria-label="Lompat ke bagian">
                        @foreach($jump as $j)
                            <a href="#{{ $j['id'] }}">{{ $j['chip'] }}</a>
                        @endforeach
                    </nav>
                @endif
            @endif

            <div class="so-rows">
                @foreach($b['levels'] as $level => $anggota)
                    <div class="so-row">
                        <h3 class="so-tier">
                            {{ $orgLevelLabels[$level] ?? 'Level ' . $level }}
                            <span class="so-count">{{ $anggota->count() }} orang</span>
                        </h3>

                        <ul class="so-cards">
                            @foreach($anggota as $o)
                            <li class="so-card">
                                <span class="so-av" aria-hidden="true">
                                    <svg viewBox="0 0 100 100" preserveAspectRatio="xMidYMax slice" focusable="false"><use href="#{{ ($o['jk'] ?? 'l') === 'p' ? 'so-wanita' : 'so-pria' }}" width="100" height="100"/></svg>
                                    @if(!empty($o['foto']))
                                        <img src="{{ asset('images/struktur/' . $o['foto']) }}" alt="" loading="lazy" onerror="this.remove()">
                                    @endif
                                </span>
                                <p class="so-name">{{ $o['nama'] }}</p>
                                <p class="so-role">{{ trim($o['jabatan']) }}</p>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

</div>
@endsection