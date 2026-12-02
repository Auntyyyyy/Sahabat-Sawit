@extends('layouts.app')

@section('title', $product->name . ' — PT Sahabat Sawit')

@section('content')

@php
    // Foto cadangan untuk hero (dipakai bila produk belum punya foto) & foto penutup (file ada di public/images).
    $fotoHero = 'sawitnumpuk.jpeg';
    $fotoCta  = 'sawitangkong.jpg';

    $gambarUtama   = $product->image ? asset('storage/' . $product->image) : null;
    $mediaGambar   = $product->media->firstWhere('type', 'image');
    $gambarManfaat = $mediaGambar ? asset('storage/' . $mediaGambar->file_path) : $gambarUtama;

    // Galeri = semua media KECUALI foto yang sudah dipakai di bagian Manfaat (supaya tidak tampil dua kali).
    $mediaGaleri = $product->media
        ->reject(fn ($m) => $mediaGambar && $m->id === $mediaGambar->id)
        ->values();

    // Hero: bila produk punya foto -> foto itu jadi latar buram + kartu 3D. Bila tidak -> foto cadangan seperti semula.
    $heroSrc = $gambarUtama ?: asset('images/' . $fotoHero);
@endphp

<style>
    /* Detail produk — gaya disamakan dengan halaman lain (gelap kehijauan, suasana bergantian). Class berawalan "pd-". */
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap');

    .pd {
        --hijau: #16321f; --hijau-muda: #2f5a3a; --emas: #e3a72f; --krem: #f2f4ec;
        --gutter: max(clamp(1.25rem, 5vw, 3.5rem), calc((100vw - 80rem) / 2));
        font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif;
        background: var(--hijau); color: var(--krem); line-height: 1.6;
    }
    .pd *, .pd *::before, .pd *::after { box-sizing: border-box; }
    .pd a { color: inherit; text-decoration: none; }
    .pd a:focus-visible, .pd button:focus-visible { outline: 3px solid var(--krem); outline-offset: 3px; }

    /* Hero berfoto */
    .pd-hero { position: relative; isolation: isolate; overflow: hidden; display: flex; align-items: flex-end; min-height: min(88vh, 54rem); background: linear-gradient(145deg, var(--hijau-muda), var(--hijau)); }
    .pd-hero::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(90deg, rgba(22,50,31,.92) 0%, rgba(22,50,31,.6) 50%, rgba(22,50,31,.2) 100%), linear-gradient(0deg, rgba(22,50,31,.85) 0%, transparent 45%); }
    .pd-hero.has-card::after { background: linear-gradient(90deg, rgba(15,36,23,.94) 0%, rgba(15,36,23,.78) 55%, rgba(15,36,23,.6) 100%), linear-gradient(0deg, rgba(15,36,23,.85) 0%, transparent 50%); }
    .pd-bg { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; }
    .pd-hero.has-card .pd-bg { filter: blur(30px) saturate(1.15); transform: scale(1.2); }
    .pd-hero-inner { width: 100%; padding: clamp(8rem, 18vh, 11rem) var(--gutter) clamp(3rem, 8vh, 5rem); }
    .pd-hero-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 3.5rem; align-items: center; }
    @media (min-width: 900px) { .pd-hero.has-card .pd-hero-grid { grid-template-columns: minmax(0, 6fr) minmax(0, 5fr); gap: 4.5rem; } }
    .pd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; font-size: .9rem; color: rgba(242,244,236,.6); }
    .pd-crumb a:hover { color: var(--krem); }
    .pd-crumb [aria-current] { color: var(--krem); }
    .pd-title { margin-top: 1.5rem; max-width: 14ch; font-size: clamp(2.6rem, 8vw, 6.5rem); font-weight: 800; line-height: 1.02; letter-spacing: -.04em; }
    .pd-hero.has-card .pd-title { font-size: clamp(2.6rem, 6.2vw, 5.5rem); }
    .pd-hero-lead { margin-top: 1.5rem; max-width: 32rem; color: rgba(242,244,236,.78); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

    /* Kartu foto 3D di hero: miring mengikuti kursor, lapisan bersusun dengan kedalaman berbeda */
    .pd-stage { --rx: 0deg; --ry: 0deg; --mx: 50%; --my: 50%; perspective: 1100px; }
    .pd-float { animation: pdFloat 6s ease-in-out infinite; }
    @keyframes pdFloat { 50% { transform: translateY(-8px); } }
    .pd-card { position: relative; display: block; width: 100%; padding: 0; border: 0; background: none; cursor: zoom-in; transform-style: preserve-3d; transform: rotateX(var(--rx)) rotateY(var(--ry)); transition: transform .2s ease-out; }
    .pd-card::before { content: ''; position: absolute; inset: 1.1rem -1.1rem -1.1rem 1.1rem; border: 2px solid var(--emas); border-radius: .85rem; transform: translateZ(-40px); }
    .pd-card-img { position: relative; display: block; border-radius: .85rem; overflow: hidden; box-shadow: 0 40px 70px rgba(0,0,0,.45); transform: translateZ(0); }
    .pd-card-img img { display: block; width: 100%; aspect-ratio: 4 / 3; max-height: 62vh; object-fit: cover; }
    .pd-card-img::after { content: ''; position: absolute; inset: 0; background: radial-gradient(520px circle at var(--mx) var(--my), rgba(255,255,255,.2), transparent 55%); opacity: 0; transition: opacity .3s; pointer-events: none; }
    .pd-card:hover .pd-card-img::after { opacity: 1; }
    .pd-card-badge { position: absolute; left: -1rem; bottom: 1.5rem; padding: .55rem 1.1rem; border-radius: .3rem; background: var(--emas); color: var(--hijau); font-weight: 700; font-size: .95rem; box-shadow: 0 14px 30px rgba(0,0,0,.35); transform: translateZ(60px); }
    .pd-card-zoom { position: absolute; right: 1rem; bottom: 1rem; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(242,244,236,.5); border-radius: 50%; background: rgba(15,36,23,.6); transform: translateZ(40px); transition: background .2s, color .2s; }
    .pd-card:hover .pd-card-zoom { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
    .pd-card-zoom svg { width: 1.1rem; height: 1.1rem; }
    @media (prefers-reduced-motion: reduce) { .pd-float { animation: none; } .pd-card { transition: none; } }

    /* Section */
    .pd-sec { padding: clamp(4rem, 10vh, 7rem) var(--gutter); }
    .pd-hero + .pd-sec, .pd-sec + .pd-sec { border-top: 1px solid rgba(242,244,236,.12); }
    .pd-label { font-size: .95rem; color: rgba(242,244,236,.6); }
    .pd-h2 { margin-top: .5rem; max-width: 20ch; font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 800; line-height: 1.05; letter-spacing: -.03em; }
    .pd-split { display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: center; }
    @media (min-width: 900px) { .pd-split { grid-template-columns: 1fr 1fr; gap: 5rem; } .pd-split-top { align-items: start; } .pd-sticky { position: sticky; top: 7rem; } }
    .pd-link { display: inline-flex; align-items: center; gap: .55rem; margin-top: 2rem; font-weight: 600; font-size: .95rem; border-bottom: 2px solid var(--emas); padding-bottom: .2rem; }
    .pd-link:hover { color: var(--emas); }

    /* Detail produk */
    .pd-cat { display: inline-block; margin-top: 1.25rem; padding: .2rem .85rem; border: 1px solid rgba(242,244,236,.35); border-radius: 99px; font-size: .85rem; color: rgba(242,244,236,.85); }
    .pd-detail { margin: 0; max-width: 40rem; font-size: 1.1rem; line-height: 1.8; color: rgba(242,244,236,.82); text-align: justify; text-justify: inter-word; hyphens: auto; }
    .pd-photo { display: block; width: 100%; height: clamp(300px, 42vw, 520px); object-fit: cover; border-radius: .25rem; background: linear-gradient(145deg, var(--hijau-muda), var(--hijau)); }

    /* Manfaat (section terang) */
    .pd-light { background: var(--krem); color: var(--hijau); }
    .pd-light .pd-label { color: rgba(22,50,31,.6); }
    .pd-benefits { list-style: none; margin: 2rem 0 0; padding: 0; }
    .pd-benefit { display: grid; grid-template-columns: 2rem 1fr; gap: 1rem; padding: 1.1rem 0; border-top: 1px solid rgba(22,50,31,.2); font-size: 1.05rem; color: rgba(22,50,31,.85); }
    .pd-benefit:last-child { border-bottom: 1px solid rgba(22,50,31,.2); }
    .pd-benefit svg { width: 1.2rem; height: 1.2rem; margin-top: .3rem; color: var(--hijau-muda); }

    /* Spesifikasi (latar paling pekat) */
    .pd-deep { background: #0f2417; }
    .pd-specs { margin: 0; }
    .pd-spec { display: grid; grid-template-columns: 1fr; gap: .25rem 2rem; padding: 1.1rem 0; border-top: 1px solid rgba(242,244,236,.2); }
    .pd-spec:last-child { border-bottom: 1px solid rgba(242,244,236,.2); }
    .pd-spec dt { font-size: .95rem; color: rgba(242,244,236,.6); }
    .pd-spec dd { margin: 0; font-size: clamp(1.15rem, 2vw, 1.5rem); font-weight: 700; letter-spacing: -.01em; line-height: 1.3; }
    @media (min-width: 640px) { .pd-spec { grid-template-columns: 14rem 1fr; align-items: baseline; } }

    /* Galeri */
    .pd-gallery { margin-top: clamp(2rem, 5vh, 3.5rem); display: grid; grid-template-columns: 1fr; gap: 1rem; }
    @media (min-width: 640px)  { .pd-gallery { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .pd-gallery { grid-template-columns: repeat(3, 1fr); } }
    .pd-gitem { display: block; width: 100%; padding: 0; border: 0; aspect-ratio: 4 / 3; overflow: hidden; border-radius: .25rem; background: linear-gradient(145deg, var(--hijau-muda), #1d4129); cursor: zoom-in; }
    .pd-gitem img, .pd-gitem video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pd-gitem img { transition: transform .6s ease; }
    .pd-gitem:hover img { transform: scale(1.04); }
    .pd-gitem.is-video { cursor: default; }

    /* Sebelumnya / selanjutnya */
    .pd-nav { display: grid; grid-template-columns: 1fr; gap: 0 3rem; }
    @media (min-width: 700px) { .pd-nav { grid-template-columns: 1fr 1fr; } }
    .pd-nav a { display: block; padding: 1.5rem 0; border-top: 1px solid rgba(242,244,236,.2); }
    .pd-nav-next { text-align: right; }
    .pd-nav small { display: block; font-size: .9rem; color: rgba(242,244,236,.6); }
    .pd-nav b { display: block; margin-top: .3rem; font-size: clamp(1.3rem, 2.6vw, 2.2rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; transition: color .25s; }
    .pd-nav a:hover b { color: var(--emas); }

    /* Penutup: latar hijau pekat, foto produk buram dan samar, dua tombol */
    .pd-band { position: relative; isolation: isolate; overflow: hidden; text-align: center; background: #0f2417; }
    .pd-band .pd-bg { opacity: .14; filter: blur(16px) grayscale(.25); transform: scale(1.12); }
    .pd-band::after { content: ''; position: absolute; inset: 0; z-index: -1; background: radial-gradient(ellipse at center, rgba(15,36,23,.35) 0%, rgba(15,36,23,.92) 80%); }
    .pd-band .pd-h2 { max-width: 18ch; margin-left: auto; margin-right: auto; font-size: clamp(2.2rem, 6vw, 4.5rem); }
    .pd-band-p { margin: 1.25rem auto 0; max-width: 36rem; color: rgba(242,244,236,.8); }
    .pd-band-btns { display: flex; flex-wrap: wrap; justify-content: center; gap: .9rem; margin-top: 2.25rem; }
    .pd-btn { display: inline-flex; align-items: center; padding: .9rem 1.8rem; border: 2px solid rgba(242,244,236,.55); border-radius: .25rem; font-weight: 700; font-size: .95rem; transition: background .2s, border-color .2s, color .2s; }
    .pd-btn:hover { background: var(--krem); border-color: var(--krem); color: var(--hijau); }
    .pd-btn--gold { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
    .pd-btn--gold:hover { background: #f0b84a; border-color: #f0b84a; color: var(--hijau); }

    /* Lightbox */
    .pd-lightbox { position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 2rem; background: rgba(5,8,5,.92); }
    .pd-lightbox[hidden] { display: none; }
    .pd-lightbox img { max-width: min(94vw, 70rem); max-height: 88vh; object-fit: contain; border-radius: .25rem; }
    .pd-lightbox-close { position: absolute; top: 1rem; right: 1.25rem; width: 44px; height: 44px; border: 1px solid rgba(242,244,236,.4); border-radius: 50%; background: transparent; color: var(--krem); font-size: 1.6rem; line-height: 1; cursor: pointer; }
    .pd-lightbox-close:hover { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
</style>

<div class="pd">

    {{-- HERO: latar = foto produk (buram) + kartu foto 3D di kanan. Tanpa foto produk -> foto cadangan seperti semula. --}}
    <header class="pd-hero {{ $gambarUtama ? 'has-card' : '' }}">
        <img class="pd-bg" src="{{ $heroSrc }}" alt="" onerror="this.style.display='none'">
        <div class="pd-hero-inner">
            <div class="pd-hero-grid">
                <div>
                    <nav class="pd-crumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Beranda</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('products') }}">Produk</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">{{ $product->name }}</span>
                    </nav>
                    <p class="pd-label" style="margin-top:1.5rem">Produk kami</p>
                    <h1 class="pd-title" style="margin-top:.5rem">{{ $product->name }}</h1>
                    @if($gambarUtama && !empty($product->description))
                        <p class="pd-hero-lead">{{ $product->description }}</p>
                    @endif
                    @if($gambarUtama)
                        <a class="pd-link" href="{{ route('contact') }}">Hubungi Kami</a>
                    @endif
                </div>

                @if($gambarUtama)
                <div class="pd-stage" id="pdStage">
                    <div class="pd-float">
                        <button type="button" class="pd-card" data-pd-zoom="{{ $gambarUtama }}" data-alt="{{ $product->name }}" aria-label="Perbesar foto {{ $product->name }}">
                            <span class="pd-card-img">
                                <img src="{{ $gambarUtama }}" alt="{{ $product->name }}" onerror="this.closest('.pd-stage').style.display='none'">
                            </span>
                            @if(!empty($product->category))
                                <span class="pd-card-badge">{{ $product->category }}</span>
                            @endif
                            <span class="pd-card-zoom" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg>
                            </span>
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </header>

    {{-- DETAIL PRODUK (foto utama sudah tampil di hero, jadi bagian ini fokus ke teks) --}}
    <section class="pd-sec">
        <div class="pd-split pd-split-top">
            <div>
                <h2 class="pd-h2">Detail Produk</h2>
                @if(!empty($product->category))
                    <span class="pd-cat">{{ $product->category }}</span>
                @endif
            </div>
            <p class="pd-detail">{{ $product->detail }}</p>
        </div>
    </section>

    {{-- MANFAAT (section terang sebagai jeda) --}}
    @if(!empty($product->manfaat))
    <section class="pd-sec pd-light">
        <div class="pd-split">
            @if($gambarManfaat)
                <img class="pd-photo" src="{{ $gambarManfaat }}" alt="Manfaat {{ $product->name }}" loading="lazy" onerror="this.style.display='none'">
            @endif
            <div>
                <p class="pd-label">Keunggulan</p>
                <h2 class="pd-h2">Manfaat</h2>
                <ul class="pd-benefits">
                    @foreach($product->manfaat as $manfaat)
                    <li class="pd-benefit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $manfaat }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
    @endif

    {{-- SPESIFIKASI (latar paling pekat) --}}
    @if(!empty($product->spesifikasi))
    <section class="pd-sec pd-deep">
        <div class="pd-split pd-split-top">
            <div class="pd-sticky">
                <p class="pd-label">Data teknis</p>
                <h2 class="pd-h2">Spesifikasi</h2>
            </div>
            <dl class="pd-specs">
                @foreach($product->spesifikasi as $key => $val)
                <div class="pd-spec">
                    <dt>{{ $key }}</dt>
                    <dd>{{ $val }}</dd>
                </div>
                @endforeach
            </dl>
        </div>
    </section>
    @endif

    {{-- GALERI FOTO & VIDEO (dari tabel product_media, diinput admin) — tanpa foto yang sudah dipakai di Manfaat --}}
    @if($mediaGaleri->isNotEmpty())
    <section class="pd-sec">
        <p class="pd-label">Dokumentasi</p>
        <h2 class="pd-h2">Galeri {{ $product->name }}</h2>
        <div class="pd-gallery">
            @foreach($mediaGaleri as $item)
                @if($item->type === 'image')
                <button type="button" class="pd-gitem" data-pd-zoom="{{ asset('storage/' . $item->file_path) }}" data-alt="{{ $product->name }}" aria-label="Perbesar foto galeri {{ $product->name }}">
                    <img src="{{ asset('storage/' . $item->file_path) }}" alt="" loading="lazy" onerror="this.style.display='none'">
                </button>
                @elseif($item->type === 'video')
                <div class="pd-gitem is-video">
                    <video controls preload="metadata">
                        <source src="{{ asset('storage/' . $item->file_path) }}" type="video/mp4">
                        Browser Anda tidak mendukung pemutaran video.
                    </video>
                </div>
                @endif
            @endforeach
        </div>
    </section>
    @endif

    {{-- PRODUK SEBELUMNYA / SELANJUTNYA --}}
    <section class="pd-sec">
        <nav class="pd-nav" aria-label="Produk lainnya">
            <a href="{{ route('products.show', $prevProduct->slug) }}">
                <small>Sebelumnya</small>
                <b>{{ $prevProduct->name }}</b>
            </a>
            <a class="pd-nav-next" href="{{ route('products.show', $nextProduct->slug) }}">
                <small>Selanjutnya</small>
                <b>{{ $nextProduct->name }}</b>
            </a>
        </nav>
    </section>

    {{-- PENUTUP: ajakan kontak untuk produk ini (latar hijau pekat + foto produk samar) --}}
    <section class="pd-sec pd-band">
        <img class="pd-bg" src="{{ $gambarUtama ?: asset('images/' . $fotoCta) }}" alt="" loading="lazy" onerror="this.style.display='none'">
        <h2 class="pd-h2">Tertarik dengan {{ $product->name }}?</h2>
        <p class="pd-band-p">Hubungi tim kami untuk informasi penawaran harga, kapasitas pengiriman, dan kerja sama.</p>
        <div class="pd-band-btns">
            <a class="pd-btn pd-btn--gold" href="https://wa.me/628139654581" target="_blank" rel="noopener noreferrer">Hubungi via WhatsApp</a>
            <a class="pd-btn" href="{{ route('contact') }}">Halaman Kontak</a>
        </div>
    </section>

    {{-- Lightbox: klik foto untuk memperbesar; tutup dengan tombol, klik latar, atau Escape --}}
    <div class="pd-lightbox" id="pdLightbox" role="dialog" aria-modal="true" aria-label="Foto diperbesar" hidden>
        <button type="button" class="pd-lightbox-close" id="pdLightboxClose" aria-label="Tutup">&times;</button>
        <img id="pdLightboxImg" src="" alt="">
    </div>

</div>

<script>
    (function () {
        const box = document.getElementById('pdLightbox');
        const img = document.getElementById('pdLightboxImg');
        const closeBtn = document.getElementById('pdLightboxClose');
        let trigger = null;

        function open(src, alt, from) {
            img.src = src; img.alt = alt;
            box.hidden = false;
            document.body.style.overflow = 'hidden';
            trigger = from;
            closeBtn.focus();
        }
        function close() {
            box.hidden = true; img.src = '';
            document.body.style.overflow = '';
            if (trigger) trigger.focus();
        }

        document.querySelectorAll('[data-pd-zoom]').forEach(function (b) {
            b.addEventListener('click', function () { open(b.dataset.pdZoom, b.dataset.alt, b); });
        });
        box.addEventListener('click', function (e) { if (e.target !== img) close(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) close(); });
    })();
</script>

<script>
    // Hero: kartu foto miring + kilau mengikuti kursor (hanya perangkat dengan mouse; di HP kartu melayang pelan lewat CSS).
    (function () {
        const stage = document.getElementById('pdStage');
        if (!stage) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

        stage.addEventListener('pointermove', function (e) {
            const r = stage.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            stage.style.setProperty('--ry', (x * 14) + 'deg');
            stage.style.setProperty('--rx', (-y * 10) + 'deg');
            stage.style.setProperty('--mx', ((x + 0.5) * 100) + '%');
            stage.style.setProperty('--my', ((y + 0.5) * 100) + '%');
        });
        stage.addEventListener('pointerleave', function () {
            stage.style.setProperty('--ry', '0deg');
            stage.style.setProperty('--rx', '0deg');
        });
    })();
</script>

@endsection