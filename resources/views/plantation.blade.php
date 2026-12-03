@extends('layouts.app')

@section('title', 'Perkebunan Kami — PT Sahabat Sawit')

@section('content')

@php
    $peta     = 'bahanbaku.png';
    $mitra    = collect($mitra_photos)->values();
@endphp

<style>
    /* Perkebunan — hero tanpa foto (ikon 3D kebun), angka sebagai titik fokus, peta selebar layar, dan galeri kemitraan. Class berawalan "pl-". */
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap');

    .pl {
        --hijau: #16321f; --hijau-muda: #2f5a3a; --emas: #e3a72f; --krem: #f2f4ec;
        --gutter: max(clamp(1.25rem, 5vw, 3.5rem), calc((100vw - 80rem) / 2));
        font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif;
        background: var(--hijau); color: var(--krem); line-height: 1.6;
    }
    .pl *, .pl *::before, .pl *::after { box-sizing: border-box; }
    .pl a { color: inherit; text-decoration: none; }
    .pl a:focus-visible, .pl button:focus-visible { outline: 3px solid var(--krem); outline-offset: 3px; }

    /* Hero tanpa foto: hijau pekat + pola barisan tanam isometrik + ikon kebun 3D */
    .pl-hero { position: relative; isolation: isolate; overflow: hidden; display: flex; align-items: center; min-height: min(92vh, 58rem); background: #0f2417; }
    .pl-hero::before { content: ''; position: absolute; inset: 0; z-index: -2; background: radial-gradient(60% 60% at 72% 50%, rgba(47,90,58,.6), transparent 70%), radial-gradient(40% 40% at 8% 100%, rgba(47,90,58,.35), transparent 70%); }
    .pl-iso { position: absolute; inset: 0; z-index: -1; width: 100%; height: 100%; pointer-events: none; -webkit-mask-image: radial-gradient(75% 80% at 70% 50%, #000 20%, transparent 100%); mask-image: radial-gradient(75% 80% at 70% 50%, #000 20%, transparent 100%); }
    .pl-hero-inner { width: 100%; padding: clamp(8rem, 18vh, 11rem) var(--gutter) clamp(3rem, 8vh, 5rem); }
    .pl-hero-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 3rem; align-items: center; }
    @media (min-width: 900px) { .pl-hero-grid { grid-template-columns: minmax(0, 6fr) minmax(0, 5fr); gap: 3rem; } }
    .pl-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; font-size: .9rem; color: rgba(242,244,236,.6); }
    .pl-crumb a:hover { color: var(--krem); }
    .pl-crumb [aria-current] { color: var(--krem); }
    .pl-title { margin-top: 1.5rem; max-width: 12ch; font-size: clamp(2.8rem, 8vw, 6.75rem); font-weight: 800; line-height: .98; letter-spacing: -.045em; }
    .pl-lead { margin-top: 1.5rem; max-width: 34rem; font-size: 1.1rem; color: rgba(242,244,236,.8); }
    .pl-cta { display: inline-flex; align-items: center; gap: .55rem; margin-top: 2rem; padding: .9rem 1.7rem; border-radius: .25rem; background: var(--emas); color: var(--hijau) !important; font-weight: 700; font-size: .95rem; transition: background .2s; }
    .pl-cta:hover { background: #f0b84a; }
    .pl-cta svg { width: 1rem; height: 1rem; }

    /* Ikon 3D: petak kebun isometrik dengan pohon sawit yang bergoyang + penanda lokasi melayang */
    .pl-stage { --rx: 0deg; --ry: 0deg; --px: 0; --py: 0; perspective: 900px; display: grid; place-items: center; }
    .pl-float { width: min(100%, 31rem); animation: plFloat 6s ease-in-out infinite; }
    .pl-stage svg { display: block; width: 100%; height: auto; overflow: visible; transform-style: preserve-3d; transform: rotateX(var(--rx)) rotateY(var(--ry)); transition: transform .25s ease-out; filter: drop-shadow(0 24px 24px rgba(0,0,0,.4)); }
    .pl-d1 { transform: translate(calc(var(--px) * 3px),  calc(var(--py) * 3px));  transition: transform .25s ease-out; }
    .pl-d2 { transform: translate(calc(var(--px) * 8px),  calc(var(--py) * 8px));  transition: transform .25s ease-out; }
    .pl-d3 { transform: translate(calc(var(--px) * 14px), calc(var(--py) * 14px)); transition: transform .25s ease-out; }
    .pl-stage [class*="pl-a-"] { transform-box: fill-box; }
    .pl-a-sway   { transform-origin: 50% 100%; animation: plSway 4.2s ease-in-out infinite; }
    .pl-a-pin    { animation: plBob 3.4s ease-in-out infinite; }
    .pl-a-ripple { transform-origin: 50% 50%; animation: plRipple 3.4s ease-out infinite; }
    @keyframes plFloat  { 50% { transform: translateY(-8px); } }
    @keyframes plSway   { 0%, 100% { transform: rotate(-2.2deg); } 50% { transform: rotate(2.2deg); } }
    @keyframes plBob    { 50% { transform: translateY(-7px); } }
    @keyframes plRipple { 0% { opacity: .7; transform: scale(.3); } 100% { opacity: 0; transform: scale(1.5); } }
    @media (prefers-reduced-motion: reduce) { .pl-float, .pl-stage [class*="pl-a-"] { animation: none !important; } .pl-stage svg, .pl-d1, .pl-d2, .pl-d3 { transition: none; } }

    /* Section */
    .pl-sec { padding: clamp(4rem, 10vh, 7rem) var(--gutter); }
    .pl-label { font-size: .95rem; color: rgba(242,244,236,.6); }
    .pl-h2 { margin-top: .5rem; max-width: 18ch; font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 800; line-height: 1.05; letter-spacing: -.03em; }
    .pl-p { margin-top: 1.25rem; max-width: 34rem; color: rgba(242,244,236,.78); }

    /* Angka: satu angka raksasa sebagai titik fokus (section terang) */
    .pl-light { background: var(--krem); color: var(--hijau); }
    .pl-light .pl-label { color: rgba(22,50,31,.6); }
    .pl-stats { display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: end; }
    @media (min-width: 900px) { .pl-stats { grid-template-columns: 7fr 5fr; gap: 5rem; } }
    .pl-bigval { margin-top: .5rem; font-size: clamp(2.4rem, 6vw, 5.5rem); font-weight: 800; line-height: 1; letter-spacing: -.05em; overflow-wrap: anywhere; }
    .pl-facts { margin: 0; }
    .pl-fact { padding: 1.1rem 0; border-top: 1px solid rgba(22,50,31,.2); }
    .pl-fact:last-child { border-bottom: 1px solid rgba(22,50,31,.2); }
    .pl-fact dt { font-size: .95rem; color: rgba(22,50,31,.6); }
    .pl-fact dd { margin: .2rem 0 0; font-size: clamp(1.3rem, 2.4vw, 1.9rem); font-weight: 700; letter-spacing: -.02em; line-height: 1.2; }

    /* Peta: selebar layar di latar paling pekat */
    .pl-deep { background: #0f2417; scroll-margin-top: 4rem; }
    .pl-map-btn { display: block; width: 100%; margin-top: 2rem; padding: 0; border: 0; background: none; cursor: zoom-in; }
    .pl-map { display: block; width: 100%; height: auto; border-radius: .25rem; background: #fff; }
    .pl-note { margin-top: 1rem; font-size: .85rem; color: rgba(242,244,236,.55); }

    /* Galeri kemitraan */
    .pl-car { display: grid; grid-template-columns: 1fr; gap: 2.5rem; align-items: center; }
    @media (max-width: 899px) { .pl-view { order: -1; } }
    @media (min-width: 900px) { .pl-car { grid-template-columns: 5fr 7fr; gap: 4rem; } }
    .pl-cap { min-height: 8rem; margin-top: 2rem; transition: opacity .15s; }
    .pl-cap.is-fading { opacity: 0; }
    .pl-cap h3 { font-size: clamp(1.4rem, 2.6vw, 2rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; }
    .pl-cap p { margin-top: .75rem; color: rgba(242,244,236,.75); }
    .pl-ctrl { margin-top: 1.5rem; display: flex; align-items: center; gap: 1rem; }
    .pl-count { min-width: 4.5rem; font-size: .9rem; font-weight: 600; color: rgba(242,244,236,.7); }
    .pl-prog { flex: 1; max-width: 12rem; height: 2px; background: rgba(242,244,236,.2); }
    .pl-prog span { display: block; width: 0; height: 100%; background: var(--emas); transition: width .5s ease; }
    .pl-btn { width: 44px; height: 44px; border-radius: 50%; border: 1px solid rgba(242,244,236,.4); background: transparent; color: var(--krem); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background .2s, border-color .2s, color .2s; }
    .pl-btn:hover { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
    .pl-btn svg { width: 20px; height: 20px; }
    .pl-btns { display: flex; gap: .6rem; margin-left: auto; }
    .pl-view { position: relative; overflow: hidden; aspect-ratio: 4 / 3; border-radius: .25rem; background: linear-gradient(145deg, var(--hijau-muda), #1d4129); touch-action: pan-y; }
    .pl-track { display: flex; height: 100%; transition: transform .5s cubic-bezier(.2,.8,.2,1); }
    .pl-slide { flex: 0 0 100%; height: 100%; }
    .pl-slide button { display: block; width: 100%; height: 100%; padding: 0; border: 0; background: none; cursor: zoom-in; }
    .pl-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }

    /* Lightbox */
    .pl-lightbox { position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 2rem; background: rgba(5,8,5,.92); }
    .pl-lightbox[hidden] { display: none; }
    .pl-lightbox img { max-width: min(94vw, 70rem); max-height: 88vh; object-fit: contain; border-radius: .25rem; }
    .pl-lightbox-close { position: absolute; top: 1rem; right: 1.25rem; width: 44px; height: 44px; border: 1px solid rgba(242,244,236,.4); border-radius: 50%; background: transparent; color: var(--krem); font-size: 1.6rem; line-height: 1; cursor: pointer; }
    .pl-lightbox-close:hover { background: var(--emas); border-color: var(--emas); color: var(--hijau); }

    @media (prefers-reduced-motion: reduce) { .pl-track, .pl-prog span, .pl-cap { transition: none; } }
</style>

<div class="pl">

    {{-- HERO tanpa foto: pola barisan tanam isometrik + ikon kebun sawit 3D --}}
    <header class="pl-hero">
        <svg class="pl-iso" aria-hidden="true" focusable="false">
            <defs>
                <pattern id="plIso" width="80" height="46.19" patternUnits="userSpaceOnUse">
                    <path d="M0 0 L80 46.19 M0 46.19 L80 0" fill="none" stroke="rgba(242,244,236,.09)" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#plIso)"/>
        </svg>

        <div class="pl-hero-inner">
            <div class="pl-hero-grid">
                <div>
                    <nav class="pl-crumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Beranda</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Perkebunan Kami</span>
                    </nav>
                    <h1 class="pl-title">Dari Bumi Rokan Hilir</h1>
                    <p class="pl-lead">Bertumbuh bersama dari sumber terbaik.</p>
                    <a class="pl-cta" href="#peta-lokasi">
                        Lihat Peta Lokasi
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                    </a>
                </div>

                <div class="pl-stage" id="plStage" aria-hidden="true">
                    <div class="pl-float">
                        <svg viewBox="0 0 260 230" focusable="false">
                            <defs>
                                <g id="plPalm">
                                    <path d="M-2.5 0 Q-1 -22 -4 -42 L1 -42 Q4 -22 2.5 0 Z" fill="#a9825a"/>
                                    <path d="M-1 -42 Q-18 -54 -30 -40 Q-16 -46 -1 -42 Z" fill="#6fae5a"/>
                                    <path d="M-1 -42 Q-14 -62 -26 -58 Q-14 -54 -1 -42 Z" fill="#8fb46a"/>
                                    <path d="M-1 -42 Q-4 -66 2 -72 Q6 -60 -1 -42 Z" fill="#6fae5a"/>
                                    <path d="M-1 -42 Q12 -62 24 -58 Q12 -54 -1 -42 Z" fill="#8fb46a"/>
                                    <path d="M-1 -42 Q16 -54 28 -40 Q14 -46 -1 -42 Z" fill="#6fae5a"/>
                                    <circle cx="-3" cy="-40" r="3" fill="#e3a72f"/>
                                    <circle cx="2" cy="-39" r="3" fill="#e3a72f"/>
                                </g>
                            </defs>

                            {{-- petak kebun isometrik berlapis dengan barisan tanam --}}
                            <g class="pl-d1">
                                <polygon points="30,178 130,208 130,216 30,186" fill="#173320"/>
                                <polygon points="230,178 130,208 130,216 230,186" fill="#10281a"/>
                                <polygon points="130,148 230,178 130,208 30,178" fill="#3b6f45" stroke="rgba(242,244,236,.35)" stroke-width="1"/>
                                <path d="M55 177.5 L155 147.5 M80 185 L180 155 M105 192.5 L205 162.5" fill="none" stroke="rgba(242,244,236,.18)" stroke-width="1"/>
                                <ellipse class="pl-a-ripple" cx="130" cy="178" rx="60" ry="18" fill="none" stroke="rgba(227,167,47,.7)" stroke-width="1.5"/>
                            </g>

                            {{-- pohon sawit, digambar dari belakang ke depan --}}
                            <g class="pl-d2">
                                <g transform="translate(130 176) scale(1.3) translate(-130 -176)">
                                <g class="pl-a-sway" style="animation-delay:-.6s"><use href="#plPalm" x="130" y="164" transform="translate(130 164) scale(.85) translate(-130 -164)"/></g>
                                <g class="pl-a-sway" style="animation-delay:-1.8s"><use href="#plPalm" x="92" y="176" transform="translate(92 176) scale(.92) translate(-92 -176)"/></g>
                                <g class="pl-a-sway" style="animation-delay:-3s"><use href="#plPalm" x="168" y="176" transform="translate(168 176) scale(.92) translate(-168 -176)"/></g>
                                <g class="pl-a-sway" style="animation-delay:-2.4s"><use href="#plPalm" x="112" y="190"/></g>
                                <g class="pl-a-sway" style="animation-delay:-1.2s"><use href="#plPalm" x="150" y="190"/></g>
                                                            </g>
                            </g>

                            {{-- penanda lokasi melayang --}}
                            <g class="pl-d3">
                                <g class="pl-a-pin">
                                    <path d="M130 72 C116 58 106 46 106 34 a24 24 0 1 1 48 0 C154 46 144 58 130 72 Z" fill="#e3a72f" stroke="#f2f4ec" stroke-width="2"/>
                                    <circle cx="130" cy="34" r="9" fill="#16321f"/>
                                </g>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ANGKA: luas area jadi titik fokus (section terang) --}}
    <section class="pl-sec pl-light">
        <div class="pl-stats">
            <div>
                <p class="pl-label">Luas area</p>
                <p class="pl-bigval">{{ $stats['luas_area'] }}</p>
            </div>
            <dl class="pl-facts">
                <div class="pl-fact"><dt>Lokasi</dt><dd>{{ $stats['lokasi'] }}</dd></div>
                <div class="pl-fact"><dt>Kemitraan</dt><dd>{{ $stats['kemitraan'] }}</dd></div>
                <div class="pl-fact"><dt>Diusahakan sendiri</dt><dd>{{ $stats['diusahakan_sendiri'] }}</dd></div>
            </dl>
        </div>
    </section>

    {{-- PETA selebar layar --}}
    <section class="pl-sec pl-deep" id="peta-lokasi">
        <p class="pl-label">Peta lokasi</p>
        <h2 class="pl-h2">Sebaran Lahan Kami</h2>
        <button type="button" class="pl-map-btn" data-pl-zoom="{{ asset('images/' . $peta) }}"
                data-alt="Peta Lokasi Perkebunan PT Sahabat Sawit di Rokan Hilir, Riau" aria-label="Perbesar peta lokasi">
            <img class="pl-map" src="{{ asset('images/' . $peta) }}"
                 alt="Peta Lokasi Perkebunan PT Sahabat Sawit di Rokan Hilir, Riau" loading="lazy"
                 onerror="this.style.display='none'">
        </button>
        <p class="pl-note">Klik peta untuk memperbesar.</p>
        <p class="pl-note">*SK : 903/MENLHK/SETJEN/PLA.2/12/2016 RIAU.</p>
    </section>

    {{-- JEJAK KEMITRAAN --}}
    @if($mitra->isNotEmpty())
    <section class="pl-sec" id="jejak-kemitraan">
        <div class="pl-car">
            <div>
                <p class="pl-label">Kemitraan</p>
                <h2 class="pl-h2">Jejak Kemitraan</h2>
                <p class="pl-p">Mengabadikan perjalanan, kerja keras, dan kebersamaan bersama para petani mitra.</p>

                <div class="pl-cap" id="plCap" aria-live="polite">
                    <h3 id="plCapTitle">{{ $mitra[0]['title'] ?? '' }}</h3>
                    <p id="plCapDesc">{{ $mitra[0]['desc'] ?? '' }}</p>
                </div>

                @if($mitra->count() > 1)
                <div class="pl-ctrl">
                    <span class="pl-count" id="plCount">01 / {{ str_pad($mitra->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="pl-prog" aria-hidden="true"><span id="plProg"></span></span>
                    <div class="pl-btns">
                        <button type="button" class="pl-btn" data-pl-nav="-1" aria-label="Foto sebelumnya">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" class="pl-btn" data-pl-nav="1" aria-label="Foto berikutnya">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
                @endif
            </div>

            <div class="pl-view" id="plView">
                <div class="pl-track" id="plTrack">
                    @foreach($mitra as $photo)
                    <div class="pl-slide">
                        <button type="button" data-pl-zoom="{{ asset('images/' . $photo['src']) }}"
                                data-alt="{{ $photo['title'] ?? 'Perkebunan mitra PT Sahabat Sawit' }}"
                                aria-label="Perbesar foto: {{ $photo['title'] ?? 'Perkebunan mitra' }}">
                            <img src="{{ asset('images/' . $photo['src']) }}" alt="{{ $photo['title'] ?? 'Perkebunan mitra PT Sahabat Sawit' }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" onerror="this.style.display='none'">
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Lightbox --}}
    <div class="pl-lightbox" id="plLightbox" role="dialog" aria-modal="true" aria-label="Foto diperbesar" hidden>
        <button type="button" class="pl-lightbox-close" id="plLightboxClose" aria-label="Tutup">&times;</button>
        <img id="plLightboxImg" src="" alt="">
    </div>

</div>

@php
    $mitraCaptions = $mitra->map(fn ($p) => ['title' => $p['title'] ?? '', 'desc' => $p['desc'] ?? ''])->values();
@endphp

<script>
    // Hero: ikon kebun miring mengikuti kursor (hanya perangkat dengan mouse). Di HP ikon tetap bergerak lewat CSS.
    (function () {
        const stage = document.getElementById('plStage');
        if (!stage) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

        stage.addEventListener('pointermove', function (e) {
            const r = stage.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            stage.style.setProperty('--ry', (x * 16) + 'deg');
            stage.style.setProperty('--rx', (-y * 12) + 'deg');
            stage.style.setProperty('--px', (x * 2).toFixed(3));
            stage.style.setProperty('--py', (y * 2).toFixed(3));
        });
        stage.addEventListener('pointerleave', function () {
            ['--rx', '--ry'].forEach(function (k) { stage.style.setProperty(k, '0deg'); });
            ['--px', '--py'].forEach(function (k) { stage.style.setProperty(k, '0'); });
        });
    })();

    (function () {
        const track = document.getElementById('plTrack');
        if (track) {
        const captions = @json($mitraCaptions);
        const n = captions.length;
        const cap = document.getElementById('plCap');
        const capTitle = document.getElementById('plCapTitle');
        const capDesc = document.getElementById('plCapDesc');
        const count = document.getElementById('plCount');
        const prog = document.getElementById('plProg');
        const view = document.getElementById('plView');
        let cur = 0;

        const pad = function (x) { return String(x).padStart(2, '0'); };

        function render(first) {
            track.style.transform = 'translateX(-' + (cur * 100) + '%)';
            if (count) count.textContent = pad(cur + 1) + ' / ' + pad(n);
            if (prog) prog.style.width = ((cur + 1) / n * 100) + '%';
            if (first) return;
            cap.classList.add('is-fading');
            setTimeout(function () {
                capTitle.textContent = captions[cur].title;
                capDesc.textContent = captions[cur].desc;
                cap.classList.remove('is-fading');
            }, 150);
        }

        function go(dir) { cur = (cur + dir + n) % n; render(); }

        document.querySelectorAll('[data-pl-nav]').forEach(function (b) {
            b.addEventListener('click', function () { go(Number(b.dataset.plNav)); });
        });

        // Geser dengan jari atau mouse
        let sx = null;
        view.addEventListener('pointerdown', function (e) { sx = e.clientX; });
        window.addEventListener('pointerup', function (e) {
            if (sx === null) return;
            const dx = e.clientX - sx; sx = null;
            if (n > 1 && Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
        });

        render(true);
        }

        // Lightbox
        const box = document.getElementById('plLightbox');
        const img = document.getElementById('plLightboxImg');
        const closeBtn = document.getElementById('plLightboxClose');
        let trigger = null;
        function open(src, alt, from) { img.src = src; img.alt = alt; box.hidden = false; document.body.style.overflow = 'hidden'; trigger = from; closeBtn.focus(); }
        function close() { box.hidden = true; img.src = ''; document.body.style.overflow = ''; if (trigger) trigger.focus(); }
        document.querySelectorAll('[data-pl-zoom]').forEach(function (b) {
            b.addEventListener('click', function () { open(b.dataset.plZoom, b.dataset.alt, b); });
        });
        box.addEventListener('click', function (e) { if (e.target !== img) close(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) close(); });
    })();
</script>
@endsection