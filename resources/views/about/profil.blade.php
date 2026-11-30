@extends('layouts.app')

@section('title', 'Profil Perusahaan — PT Sahabat Sawit')

@section('content')
@include('about._style')

@php
    // Ringkasan cepat di bagian pengantar (semuanya diambil dari isi halaman ini).
    $ringkas = [
        ['Pendiri', 'Siswaja Muljadi'],
        ['Lokasi',  'Kabupaten Rokan Hilir, Riau'],
        ['Bidang',  'Perkebunan & industri kelapa sawit'],
    ];

    // Milestone perusahaan (urut dari yang terlama).
    // tanggal = opsional (tampil di atas tahun), nomor = opsional (nomor sertifikat).
    // foto = path di folder public TANPA ekstensi (jpg, jpeg, png, atau webp dicari otomatis).
    // Kalau file belum ada, tahun itu tampil tanpa foto.
    // fit = 'contain' untuk dokumen/sertifikat (tidak dipotong); tanpa 'fit' berarti foto dipotong memenuhi bingkai (cover).
    // 'teks' boleh berisi HTML sederhana (mis. <i>) karena ditulis langsung di sini, bukan dari input pengguna.
    $milestone = [
        [
            'tahun'   => '2008',
            'foto'    => 'images/milestone/2008',
            'tanggal' => null,
            'judul'   => 'Pembelian Lahan',
            'teks'    => 'Pembelian tanah dan pengurusan sertifikat.',
            'nomor'   => null,
        ],
        [
            'tahun'   => '2014',
            'foto'    => 'images/milestone/2014',
            'tanggal' => null,
            'judul'   => 'Perubahan Status Lahan',
            'teks'    => 'Lahan berubah status menjadi Areal Penggunaan Lain (APL). Izin usaha terbit dan pembangunan dilanjutkan.',
            'nomor'   => null,
        ],
        [
            'tahun'   => '2022',
            'foto'    => 'images/milestone/2022',
            'tanggal' => null,
            'judul'   => 'Pembangunan Pabrik',
            'teks'    => 'Pembangunan Pabrik Kelapa Sawit (PKS).',
            'nomor'   => null,
        ],
        [
            'tahun'   => '2023',
            'foto'    => 'images/milestone/2023',
            'tanggal' => '14 Juli',
            'judul'   => 'Komisioning Pabrik',
            'teks'    => 'Komisioning pabrik dengan kapasitas olah 45 ton per jam.',
            'nomor'   => null,
        ],
        [
            'tahun'   => '2025',
            'foto'    => 'images/milestone/2025',
            'fit'     => 'contain',
            'tanggal' => null,
            'judul'   => 'Sertifikat Halal',
            'teks'    => 'Terbit Sertifikat Jaminan Produk Halal (SJPH) dari penyelenggara Jaminan Produk Halal.',
            'nomor'   => 'IDE 14410023032130625',
        ],
        [
            'tahun'   => '2026',
            'foto'    => 'images/milestone/2026',
            'fit'     => 'contain',
            'tanggal' => null,
            'judul'   => 'Sertifikat ISPO dan Peningkatan Kapasitas',
            'teks'    => 'Terbit sertifikat <i>Indonesian Sustainable Palm Oil</i> (ISPO). Kapasitas olah ditingkatkan menjadi 60 ton per jam.',
            'nomor'   => 'SPO.26171.TSI',
        ],
    ];
    // Cari file foto dengan ekstensi apa pun yang tersedia.
    $cariFoto = function (?string $dasar) {
        if (!$dasar) return null;
        if (file_exists(public_path($dasar)) && is_file(public_path($dasar))) return $dasar;
        foreach (['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG'] as $e) {
            if (file_exists(public_path($dasar . '.' . $e))) return $dasar . '.' . $e;
        }
        return null;
    };

    // Foto untuk bagian "Perjalanan kami" (di bawah judul). Simpan di public/images/perjalanan.jpg
    // (atau .jpeg / .png / .webp). Selama file belum ada, bingkai foto tidak ditampilkan.
    $fotoKisah = $cariFoto('images/perjalanan');
@endphp

<style>
    /* Profil perusahaan — pengantar berfoto, milestone, lalu kisah dengan kutipan. Class berawalan "pf-". */
    .pf-sec { --pf-gutter: max(clamp(1.25rem, 5vw, 3.5rem), calc((100vw - 80rem) / 2)); padding: clamp(3rem, 8vh, 5rem) var(--pf-gutter); scroll-margin-top: calc(var(--nav-h) + var(--tabs-h)); }
    .pf-dark { border-top: 1px solid rgba(242,244,236,.12); }
    .pf-deep { background: #0f2417; border-top: 1px solid rgba(242,244,236,.12); }

    .pf-label { font-size: .95rem; color: rgba(242,244,236,.6); }
    .pf-h2 { margin-top: .5rem; max-width: 20ch; font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 800; line-height: 1.05; letter-spacing: -.03em; }

    /* Pengantar: foto berbingkai emas + teks */
    .pf-intro { overflow-x: clip; }
    .pf-intro-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 3.5rem; align-items: center; }
    @media (min-width: 900px) { .pf-intro-grid { grid-template-columns: minmax(0, 5fr) minmax(0, 6fr); gap: 5rem; } }
    .pf-photo { position: relative; isolation: isolate; margin: 0; }
    .pf-photo::before { content: ''; position: absolute; z-index: -1; inset: 1rem -1rem -1rem 1rem; border: 2px solid #e3a72f; border-radius: .5rem; }
    .pf-photo img { display: block; width: 100%; aspect-ratio: 4 / 5; max-height: 34rem; object-fit: cover; border-radius: .5rem; background: linear-gradient(145deg, #2f5a3a, #16321f); }
    .pf-badge { position: absolute; left: -.75rem; bottom: 1.75rem; padding: .7rem 1.1rem; border-radius: .25rem; background: #e3a72f; color: #16321f; box-shadow: 0 14px 30px rgba(0,0,0,.3); }
    .pf-badge small { display: block; font-size: .8rem; font-weight: 600; opacity: .8; }
    .pf-badge b { display: block; font-size: 1.9rem; font-weight: 800; line-height: 1; letter-spacing: -.03em; }

    .pf-lead { margin-top: 1.5rem; font-size: clamp(1.15rem, 1.8vw, 1.4rem); font-weight: 600; line-height: 1.45; letter-spacing: -.01em; color: #f2f4ec; }
    .pf-p { margin-top: 1.1rem; max-width: 38rem; color: rgba(242,244,236,.78); }
    .pf-tiles { margin: 2rem 0 0; padding: 0; display: grid; grid-template-columns: minmax(0, 1fr); gap: .75rem; }
    @media (min-width: 640px) { .pf-tiles { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .pf-tile { padding: 1rem 1.1rem; border: 1px solid rgba(242,244,236,.14); border-radius: .5rem; background: rgba(242,244,236,.05); }
    .pf-tile dt { font-size: .85rem; color: rgba(242,244,236,.55); }
    .pf-tile dd { margin: .25rem 0 0; font-weight: 700; line-height: 1.3; }

    /* Milestone: kartu bergeser ke samping saat halaman di-scroll (seperti "Mengapa Memilih SSRS"). Class berawalan "pf-hs". */
    .pf-hs { --pf-gutter: max(clamp(1.25rem, 5vw, 3.5rem), calc((100vw - 80rem) / 2)); padding: clamp(3rem, 8vh, 5rem) var(--pf-gutter); border-top: 1px solid rgba(242,244,236,.12); scroll-margin-top: calc(var(--nav-h) + var(--tabs-h)); }
    .pf-hs-title { margin: .5rem 0 0; font-size: clamp(2.2rem, 5.5vw, 4.25rem); font-weight: 800; line-height: 1; letter-spacing: -.045em; color: #f2f4ec; }
    .pf-hs-view { margin: clamp(1.75rem, 4vh, 2.75rem) calc(var(--pf-gutter) * -1) 0; }

    /* Dasar (HP, tablet, atau "reduce motion"): geser dengan jari/trackpad. */
    .pf-hs-track { display: flex; gap: 1.25rem; padding: .5rem var(--pf-gutter) 1rem; overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-left: var(--pf-gutter); scrollbar-width: thin; perspective: 1000px; }
    .pf-hs-bar { display: none; }

    .pf-hs-card { position: relative; flex: 0 0 min(82vw, 19rem); display: flex; flex-direction: column; min-height: clamp(21rem, 52vh, 27rem); overflow: hidden; scroll-snap-align: start; border: 1px solid rgba(242,244,236,.14); border-radius: .75rem; background: linear-gradient(180deg, rgba(242,244,236,.1), rgba(242,244,236,.03)); transition: transform .18s ease-out; will-change: transform; }
    .pf-hs-no { position: absolute; z-index: 2; top: 1rem; left: 1rem; padding: .35rem .7rem; border: 1px solid rgba(227,167,47,.6); border-radius: .4rem; background: rgba(15,36,23,.78); font-size: .95rem; font-weight: 800; letter-spacing: -.01em; color: #e3a72f; -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .pf-hs-foto { position: relative; display: block; flex: 1 1 auto; min-height: 9rem; border-bottom: 1px solid rgba(242,244,236,.12); background: #0f2417; cursor: zoom-in; }
    .pf-hs-foto img { position: absolute; inset: 0; display: block; width: 100%; height: 100%; object-fit: cover; }
    .pf-hs-foto.is-contain img { box-sizing: border-box; padding: 3.25rem .75rem .75rem; object-fit: contain; }
    .pf-hs-foto:focus-visible { outline: 2px solid #e3a72f; outline-offset: -4px; }
    .pf-hs-body { margin-top: auto; padding: 1.25rem 1.4rem 1.5rem; }
    .pf-hs-date { display: block; margin-bottom: .3rem; font-size: .85rem; font-weight: 600; color: rgba(242,244,236,.6); }
    .pf-hs-card h3 { margin: 0; font-size: 1.3rem; font-weight: 800; line-height: 1.2; letter-spacing: -.03em; color: #f2f4ec; }
    .pf-hs-card p { margin: .6rem 0 0; font-size: .95rem; line-height: 1.6; color: rgba(242,244,236,.78); }
    .pf-hs-card .pf-hs-nomor { margin-top: .75rem; font-size: .8rem; color: rgba(242,244,236,.55); overflow-wrap: anywhere; }

    /* Desktop: bagian ini "menempel" di layar, dan scroll ke bawah menggeser kartu ke samping. */
    .pf-hs.is-pin { padding: 0; }
    .pf-hs.is-pin .pf-hs-pin { position: sticky; top: calc(var(--nav-h) + var(--tabs-h)); display: flex; flex-direction: column; justify-content: center; height: calc(100vh - var(--nav-h) - var(--tabs-h)); height: calc(100dvh - var(--nav-h) - var(--tabs-h)); padding-left: var(--pf-gutter); overflow: hidden; }
    .pf-hs.is-pin .pf-hs-head { padding-right: var(--pf-gutter); }
    .pf-hs.is-pin .pf-hs-view { margin-left: 0; margin-right: 0; overflow: hidden; }
    .pf-hs.is-pin .pf-hs-track { padding: .5rem 0 1rem; overflow: visible; scroll-snap-type: none; will-change: transform; }
    .pf-hs.is-pin .pf-hs-card { flex-basis: clamp(17rem, 24vw, 21rem); }
    .pf-hs.is-pin .pf-hs-bar { display: block; position: absolute; left: var(--pf-gutter); right: var(--pf-gutter); bottom: 1.25rem; height: 2px; background: rgba(242,244,236,.14); }
    .pf-hs.is-pin .pf-hs-bar i { display: block; height: 100%; background: #e3a72f; transform-origin: left; transform: scaleX(var(--p, 0)); }

    /* Kisah perusahaan: judul + foto menempel di kiri, linimasa bab di kanan */
    .pf-clip { overflow-x: clip; }
    .pf-story { display: grid; grid-template-columns: minmax(0, 1fr); gap: 2.5rem; }
    @media (min-width: 900px) {
        .pf-story { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 5rem; align-items: start; }
        .pf-sticky { position: sticky; top: calc(var(--nav-h) + var(--tabs-h) + 1.5rem); }
    }
    .pf-pfoto { position: relative; isolation: isolate; margin: 2rem 0 0; }
    .pf-pfoto::before { content: ''; position: absolute; z-index: -1; inset: 1rem -1rem -1rem 1rem; border: 2px solid #e3a72f; border-radius: .5rem; }
    .pf-pfoto img { display: block; width: 100%; aspect-ratio: 4 / 3; max-height: 44vh; object-fit: cover; border-radius: .5rem; background: linear-gradient(145deg, #2f5a3a, #16321f); }

    .pf-tl { --tl: 1; position: relative; list-style: none; margin: 0; padding: 0 0 0 3.5rem; max-width: 42rem; }
    .pf-tl::before, .pf-tl::after { content: ''; position: absolute; left: 1.1rem; top: .4rem; bottom: .4rem; width: 2px; }
    .pf-tl::before { background: rgba(242,244,236,.14); }
    .pf-tl::after { background: #e3a72f; transform-origin: top; transform: scaleY(var(--tl)); transition: transform .25s ease-out; }
    .pf-tl > li { position: relative; padding-bottom: 2.75rem; }
    .pf-tl > li:last-child { padding-bottom: 0; }
    .pf-tl-no { position: absolute; left: -3.5rem; top: -.15rem; width: 2.25rem; height: 2.25rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; border: 2px solid #e3a72f; background: #e3a72f; color: #16321f; font-size: .8rem; font-weight: 800; z-index: 1; transition: background .3s, color .3s, border-color .3s; }
    .pf-js .pf-tl > li[data-pf-step]:not(.is-on) .pf-tl-no { background: #0f2417; color: rgba(242,244,236,.5); border-color: rgba(242,244,236,.25); }
    .pf-tl-tag { margin: 0 0 .5rem; font-size: .85rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #e3a72f; }
    .pf-tl p { margin: 0; font-size: 1.05rem; line-height: 1.75; text-align: left; color: rgba(242,244,236,.8); }
    .pf-tl strong { color: #f2f4ec; }
    .pf-tl .pf-first { font-size: 1.25rem; line-height: 1.6; color: #f2f4ec; }
    .pf-quote { margin: 0; padding: .25rem 0 .25rem 1.5rem; border-left: 3px solid #e3a72f; font-size: clamp(1.5rem, 3vw, 2.2rem); font-weight: 800; line-height: 1.2; letter-spacing: -.03em; color: #f2f4ec; }
    .pf-milestone { padding: 1.5rem; border: 1px solid rgba(227,167,47,.4); border-radius: .5rem; background: rgba(227,167,47,.08); }
    .pf-milestone p { margin: 0; color: rgba(242,244,236,.9); }
    @media (prefers-reduced-motion: reduce) { .pf-tl::after { transition: none; } }
</style>

<div class="ab">

    @include('about._hero', [
        'title' => 'Mengenal PT. Sahabat Sawit Rokan Sejahtera',
        'lead'  => 'Perusahaan perkebunan kelapa sawit yang tumbuh dan berkembang di Kabupaten Rokan Hilir, Provinsi Riau.',
        'chips' => true,
    ])

    {{-- PENGANTAR: foto berbingkai + profil singkat --}}
    <section class="pf-sec pf-intro">
        <div class="pf-intro-grid">
            <figure class="pf-photo">
                <img src="{{ asset('images/viewatas.jpg') }}" alt="Tim PT Sahabat Sawit di area perkebunan" onerror="this.closest('.pf-photo').style.display='none'">
                <figcaption class="pf-badge"><small>Berdiri sejak</small><b>2008</b></figcaption>
            </figure>

            <div>
                <p class="pf-label">Profil perusahaan</p>
                <h2 class="pf-h2">Berkembang Bersama Alam dan Masyarakat.</h2>
                <p class="pf-lead">
                    PT. Sahabat Sawit Rokan Sejahtera adalah perusahaan yang bergerak di bidang perkebunan dan industri kelapa sawit di Kabupaten Rokan Hilir, Riau. Sejak berdiri, kami berkomitmen mengelola perkebunan secara profesional dan bertanggung jawab, sekaligus menjaga kelestarian lingkungan dan memberikan manfaat bagi masyarakat sekitar.
                </p>
                <p class="pf-p">
                    Kami percaya bahwa pertumbuhan bisnis yang berkelanjutan hanya dapat dicapai melalui keseimbangan antara produktivitas, tanggung jawab sosial, dan pelestarian lingkungan.
                </p>

                <dl class="pf-tiles">
                    @foreach($ringkas as [$k, $v])
                    <div class="pf-tile"><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- MILESTONE: id "awal-perjalanan" dipertahankan agar tautan/tab yang sudah ada tetap berfungsi --}}
    <section class="pf-hs" id="awal-perjalanan">
        <div class="pf-hs-pin">
            <div class="pf-hs-head">
                <p class="pf-label">Jejak perjalanan</p>
                <h2 class="pf-hs-title">Milestone Perusahaan</h2>
            </div>

            <div class="pf-hs-view">
                <div class="pf-hs-track" id="pfTrack">
                    @foreach($milestone as $m)
                    @php $foto = $cariFoto($m['foto'] ?? null); @endphp
                    <article class="pf-hs-card" data-tilt="6">
                        <span class="pf-hs-no">{{ $m['tahun'] }}</span>
                        @if($foto)
                        <a class="pf-hs-foto {{ ($m['fit'] ?? 'cover') === 'contain' ? 'is-contain' : '' }}" href="{{ asset($foto) }}" target="_blank" rel="noopener" aria-label="Buka foto {{ $m['judul'] }} ukuran penuh">
                            <img src="{{ asset($foto) }}" alt="Dokumentasi {{ $m['judul'] }} tahun {{ $m['tahun'] }}" loading="lazy" draggable="false">
                        </a>
                        @endif
                        <div class="pf-hs-body">
                            @if($m['tanggal'])<span class="pf-hs-date">{{ $m['tanggal'] }} {{ $m['tahun'] }}</span>@endif
                            <h3>{{ $m['judul'] }}</h3>
                            <p>{!! $m['teks'] !!}</p>
                            @if($m['nomor'])<p class="pf-hs-nomor">Nomor: {{ $m['nomor'] }}</p>@endif
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>

            <div class="pf-hs-bar" aria-hidden="true"><i></i></div>
        </div>
    </section>

    {{-- KISAH PERUSAHAAN: judul + foto menempel di kiri, linimasa bab di kanan --}}
    <section class="pf-sec pf-deep pf-clip" id="kisah-perusahaan">
        <div class="pf-story">
            <div class="pf-sticky">
                <p class="pf-label">Perjalanan kami</p>
                <h2 class="pf-h2">Dari Langkah Sederhana</h2>
                @if($fotoKisah)
                <figure class="pf-pfoto">
                    <img src="{{ asset($fotoKisah) }}" alt="Perjalanan PT. Sahabat Sawit Rokan Sejahtera" loading="lazy" onerror="this.closest('.pf-pfoto').style.display='none'">
                </figure>
                @endif
            </div>

            <ol class="pf-tl" id="pfTl" lang="id">
                <li data-pf-step>
                    <span class="pf-tl-no" aria-hidden="true">01</span>
                    <p class="pf-tl-tag">2008</p>
                    <p class="pf-first">
                        Perjalanan <strong>PT. Sahabat Sawit Rokan Sejahtera (SSRS)</strong> berawal dari sebuah langkah sederhana yang penuh keyakinan. Didirikan oleh Siswaja Muljadi, PT. SSRS mulai berdiri di lokasi yang hingga kini menjadi tempat beroperasinya perusahaan sejak tahun 2008.
                    </p>
                </li>

                <li>
                    <blockquote class="pf-quote">“Sebuah langkah sederhana yang penuh keyakinan.”</blockquote>
                </li>

                <li data-pf-step>
                    <span class="pf-tl-no" aria-hidden="true">02</span>
                    <p class="pf-tl-tag">Sebelum SSRS</p>
                    <p>
                        Sebelum mendirikan PT. SSRS, Siswaja Muljadi telah lebih dahulu berkecimpung dalam dunia kelapa sawit sebagai pemasok Tandan Buah Segar (TBS) kepada PT. Sawit Riau Makmur, salah satu Pabrik Kelapa Sawit (PKS) yang berlokasi di Desa Teluk Mega, Kecamatan Tanah Putih, Kabupaten Rokan Hilir.
                    </p>
                </li>

                <li data-pf-step>
                    <span class="pf-tl-no" aria-hidden="true">03</span>
                    <p class="pf-tl-tag">Titik awal</p>
                    <p>
                        Berbekal pengalaman, pemahaman terhadap industri kelapa sawit, serta semangat untuk terus berkembang, perjalanan tersebut kemudian menjadi titik awal berdirinya PT. SSRS. Dari sebuah langkah awal yang sederhana, perusahaan terus bertumbuh dan membangun fondasi untuk menjadi bagian dari perkembangan industri kelapa sawit di Kabupaten Rokan Hilir.
                    </p>
                </li>

                <li data-pf-step>
                    <span class="pf-tl-no" aria-hidden="true">04</span>
                    <p class="pf-tl-tag">14 Juli 2023</p>
                    <div class="pf-milestone">
                        <p>
                            Setelah melalui berbagai proses perkembangan, <strong>PT. Sahabat Sawit Rokan Sejahtera resmi mulai beroperasi pada 14 Juli 2023</strong>, menjadi salah satu tonggak penting dalam perjalanan dan perkembangan perusahaan.
                        </p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

</div>
<script>
    // Milestone: di desktop bagian ini menempel di layar dan scroll menggeser kartu ke samping.
    // Di HP/tablet atau dengan "reduce motion", kartu digeser dengan jari seperti biasa.
    (function () {
        var sec = document.getElementById('awal-perjalanan');
        var track = document.getElementById('pfTrack');
        if (!sec || !track) return;

        var pin = sec.querySelector('.pf-hs-pin');
        var view = sec.querySelector('.pf-hs-view');
        var fill = sec.querySelector('.pf-hs-bar i');
        var cards = Array.prototype.slice.call(track.children);
        var mq = window.matchMedia('(min-width: 900px) and (prefers-reduced-motion: no-preference)');
        var on = false, shift = 0, stickyTop = 0, ticking = false;

        function setup() {
            on = mq.matches;
            sec.classList.toggle('is-pin', on);
            if (!on) { sec.style.height = ''; track.style.transform = ''; return; }

            var cs = getComputedStyle(pin);
            stickyTop = parseFloat(cs.top) || 0;
            var gutter = parseFloat(cs.paddingLeft) || 0;
            var last = cards[cards.length - 1];
            shift = Math.max(0, last.offsetLeft + last.offsetWidth + gutter - view.clientWidth);
            sec.style.height = (pin.offsetHeight + shift) + 'px';
            update();
        }
        function update() {
            if (!on) return;
            var p = shift ? (stickyTop - sec.getBoundingClientRect().top) / shift : 0;
            p = Math.max(0, Math.min(1, p));
            track.style.transform = 'translate3d(' + (-p * shift) + 'px,0,0)';
            if (fill) fill.parentNode.style.setProperty('--p', p);
        }

        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () { update(); ticking = false; });
        }, { passive: true });
        window.addEventListener('resize', setup);
        window.addEventListener('load', setup);
        if (mq.addEventListener) mq.addEventListener('change', setup);
        setup();

        // Efek miring halus saat kursor di atas kartu (hanya perangkat dengan mouse).
        if (window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)').matches) {
            cards.forEach(function (card) {
                var max = parseFloat(card.dataset.tilt) || 6;
                card.addEventListener('pointermove', function (e) {
                    var r = card.getBoundingClientRect();
                    var x = (e.clientX - r.left) / r.width - .5;
                    var y = (e.clientY - r.top) / r.height - .5;
                    card.style.transform = 'perspective(900px) rotateX(' + (-y * max * 2) + 'deg) rotateY(' + (x * max * 2) + 'deg)';
                });
                card.addEventListener('pointerleave', function () { card.style.transform = ''; });
            });
        }
    })();
</script>
<script>
    // Perjalanan kami: penanda bab menyala dan garis emas memanjang mengikuti scroll.
    // Tanpa JavaScript atau dengan "reduce motion", semua bab tampil menyala.
    (function () {
        var sec = document.getElementById('kisah-perusahaan');
        var tl = document.getElementById('pfTl');
        if (!sec || !tl) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var items = Array.prototype.slice.call(tl.querySelectorAll('[data-pf-step]'));
        sec.classList.add('pf-js');
        var ticking = false;

        function update() {
            var vh = window.innerHeight, r = tl.getBoundingClientRect(), lastY = 0;
            items.forEach(function (it) {
                var t = it.getBoundingClientRect().top;
                if (t < vh * 0.62) { it.classList.add('is-on'); lastY = Math.max(lastY, t - r.top + 18); }
                else { it.classList.remove('is-on'); }
            });
            tl.style.setProperty('--tl', Math.min(1, Math.max(0, lastY / (r.height || 1))));
        }
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () { update(); ticking = false; });
        }, { passive: true });
        window.addEventListener('resize', update);
        window.addEventListener('load', update);
        update();
    })();
</script>
@endsection