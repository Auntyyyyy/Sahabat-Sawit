@extends('layouts.app')

@section('title', 'Keberlanjutan — PT Sahabat Sawit')

@section('content')

<style>
    /* Halaman Keberlanjutan — gaya disamakan dengan Home/Produk/Tentang Kami/Kontak. Class berawalan "sb-". */
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap');

    .sb {
        --hijau: #16321f; --hijau-muda: #2f5a3a; --emas: #e3a72f; --krem: #f2f4ec;
        --gutter: max(clamp(1.25rem, 5vw, 3.5rem), calc((100vw - 80rem) / 2));
        font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif;
        background: var(--hijau); color: var(--krem); line-height: 1.6;
    }
    .sb *, .sb *::before, .sb *::after { box-sizing: border-box; }
    .sb a { color: inherit; text-decoration: none; }
    .sb a:focus-visible, .sb button:focus-visible { outline: 3px solid var(--krem); outline-offset: 3px; }

    /* Hero tanpa foto: hijau pekat + garis kontur halus + ikon 3D bergerak */
    .sb-hero { position: relative; isolation: isolate; overflow: hidden; display: flex; align-items: center; min-height: min(92vh, 58rem); background: #0f2417; }
    .sb-hero::before { content: ''; position: absolute; inset: 0; z-index: -2; background: radial-gradient(60% 60% at 72% 45%, rgba(47,90,58,.6), transparent 70%), radial-gradient(40% 40% at 10% 100%, rgba(47,90,58,.35), transparent 70%); }
    .sb-contour { position: absolute; inset: 0; z-index: -1; width: 100%; height: 100%; pointer-events: none; }
    .sb-hero-inner { width: 100%; padding: clamp(8rem, 18vh, 11rem) var(--gutter) clamp(3rem, 8vh, 5rem); }
    .sb-hero-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 3rem; align-items: center; }
    @media (min-width: 900px) { .sb-hero-grid { grid-template-columns: minmax(0, 6fr) minmax(0, 5fr); gap: 3rem; } }
    .sb-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; font-size: .9rem; color: rgba(242,244,236,.6); }
    .sb-crumb a:hover { color: var(--krem); }
    .sb-crumb [aria-current] { color: var(--krem); }
    .sb-title { margin-top: 1.5rem; max-width: 14ch; font-size: clamp(2.6rem, 7vw, 6rem); font-weight: 800; line-height: 1.02; letter-spacing: -.04em; }
    .sb-lead { margin-top: 1.5rem; max-width: 36rem; color: rgba(242,244,236,.75); }
    .sb-cta { display: inline-flex; align-items: center; gap: .55rem; margin-top: 2rem; padding: .9rem 1.7rem; border-radius: .25rem; background: var(--emas); color: var(--hijau) !important; font-weight: 700; font-size: .95rem; transition: background .2s; }
    .sb-cta:hover { background: #f0b84a; }
    .sb-cta svg { width: 1rem; height: 1rem; }

    /* Tiga angka ringkas dalam kartu kaca */
    .sb-hero-stats { margin: clamp(2.25rem, 5vh, 3.25rem) 0 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(9.5rem, 1fr)); gap: 1rem; max-width: 40rem; }
    .sb-hs { padding: 1rem 1.2rem; border: 1px solid rgba(242,244,236,.16); border-radius: .6rem; background: rgba(242,244,236,.06); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .sb-hs b { display: block; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; color: var(--emas); }
    .sb-hs span { display: block; margin-top: .25rem; font-size: .85rem; line-height: 1.35; color: rgba(242,244,236,.75); }

    /* Ikon 3D: bumi dipeluk dua daun, miring mengikuti kursor, lapisan bergeser berbeda */
    .sb-stage { --rx: 0deg; --ry: 0deg; --px: 0; --py: 0; perspective: 900px; display: grid; place-items: center; }
    .sb-float { width: min(100%, 30rem); animation: sbFloat 6s ease-in-out infinite; }
    .sb-stage svg { display: block; width: 100%; height: auto; overflow: visible; transform-style: preserve-3d; transform: rotateX(var(--rx)) rotateY(var(--ry)); transition: transform .25s ease-out; filter: drop-shadow(0 24px 24px rgba(0,0,0,.4)); }
    .sb-d1 { transform: translate(calc(var(--px) * 3px),  calc(var(--py) * 3px));  transition: transform .25s ease-out; }
    .sb-d2 { transform: translate(calc(var(--px) * 8px),  calc(var(--py) * 8px));  transition: transform .25s ease-out; }
    .sb-d3 { transform: translate(calc(var(--px) * 14px), calc(var(--py) * 14px)); transition: transform .25s ease-out; }
    .sb-stage [class*="sb-a-"] { transform-box: fill-box; }
    .sb-a-leafl { transform-origin: 100% 100%; animation: sbSwayL 4.5s ease-in-out infinite; }
    .sb-a-leafr { transform-origin: 0% 100%; animation: sbSwayR 4.5s ease-in-out infinite; }
    .sb-a-glow  { transform-origin: 50% 50%; animation: sbGlow 4s ease-in-out infinite; }
    .sb-a-shadow { transform-origin: 50% 50%; animation: sbShadow 6s ease-in-out infinite; }
    @keyframes sbFloat  { 50% { transform: translateY(-8px); } }
    @keyframes sbSwayL  { 50% { transform: rotate(-4deg); } }
    @keyframes sbSwayR  { 50% { transform: rotate(4deg); } }
    @keyframes sbGlow   { 50% { transform: scale(1.12); opacity: .35; } }
    @keyframes sbShadow { 50% { transform: scale(.88); opacity: .6; } }
    @media (prefers-reduced-motion: reduce) { .sb-float, .sb-stage [class*="sb-a-"] { animation: none !important; } .sb-stage svg, .sb-d1, .sb-d2, .sb-d3 { transition: none; } }

    .sb-sec { padding: clamp(4rem, 10vh, 7rem) var(--gutter); }
    .sb-hero + .sb-sec, .sb-sec + .sb-sec { border-top: 1px solid rgba(242,244,236,.12); }
    .sb-label { font-size: .95rem; color: rgba(242,244,236,.6); }
    .sb-h2 { margin-top: .5rem; max-width: 20ch; font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 800; line-height: 1.05; letter-spacing: -.03em; }
    .sb-p { margin-top: 1.25rem; max-width: 40rem; color: rgba(242,244,236,.78); }
    .sb-link { display: inline-flex; align-items: center; gap: .55rem; margin-top: 2rem; font-weight: 600; font-size: .95rem; border-bottom: 2px solid var(--emas); padding-bottom: .2rem; }
    .sb-link:hover { color: var(--emas); }

    /* Pernyataan: satu kalimat besar, rata tengah, di latar paling pekat */
    .sb-statement { background: #0f2417; text-align: center; }
    .sb-statement p { margin: 0 auto; max-width: 26em; font-size: clamp(1.6rem, 3.8vw, 3.2rem); font-weight: 800; line-height: 1.15; letter-spacing: -.03em; }

    /* Pilar: section terang sebagai jeda; judul + pengantar di atas, kotak-kotak kecil berjajar di bawahnya */
    .sb-light { background: var(--krem); color: var(--hijau); }
    .sb-light .sb-label { color: rgba(22,50,31,.6); }
    .sb-light .sb-p { color: rgba(22,50,31,.75); }
    .sb-pil-head { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem 3rem; align-items: end; }
    @media (min-width: 900px) { .sb-pil-head { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } .sb-pil-head .sb-p { margin-top: 0; justify-self: end; } }

    /* Kotak pilar: kompak, otomatis menyesuaikan jumlah kolom (5 sejajar di desktop lebar) */
    .sb-pillars { list-style: none; margin: clamp(1.75rem, 4vh, 2.5rem) 0 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(12.5rem, 1fr)); gap: 1rem; }
    .sb-pil { position: relative; display: flex; flex-direction: column; padding: 1.25rem 1.15rem 1.3rem; border: 1px solid rgba(22,50,31,.14); border-radius: .5rem; background: #fff; transition: transform .3s, border-color .3s, box-shadow .3s; }
    .sb-pil::before { content: ''; position: absolute; left: 1.15rem; top: -1px; width: 2rem; height: 3px; background: var(--emas); }
    .sb-pil-no { align-self: flex-start; display: inline-flex; align-items: center; justify-content: center; width: 2.4rem; height: 2.4rem; border-radius: .3rem; background: var(--hijau); color: var(--emas); font-size: .95rem; font-weight: 800; line-height: 1; }
    .sb-pil h3 { margin-top: .9rem; font-size: 1.05rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.25; }
    .sb-pil p { margin-top: .5rem; font-size: .85rem; line-height: 1.55; color: rgba(22,50,31,.75); }
    @media (hover: hover) and (prefers-reduced-motion: no-preference) {
        .sb-pil:hover { transform: translateY(-3px); border-color: var(--hijau-muda); box-shadow: 0 12px 24px rgba(22,50,31,.1); }
    }

    /* Angka: pita lebar hijau (tanpa foto), angka raksasa rata tengah */
    .sb-band { position: relative; overflow: hidden; text-align: center; background: linear-gradient(145deg, #1d4129, var(--hijau)); }
    .sb-band .sb-h2, .sb-band .sb-p { margin-left: auto; margin-right: auto; }
    .sb-stats { margin: clamp(2.5rem, 6vh, 4rem) 0 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(11rem, 1fr)); gap: 2.5rem 3rem; }
    .sb-stat-value { font-size: clamp(3rem, 8vw, 6.5rem); font-weight: 800; letter-spacing: -.05em; line-height: 1; color: var(--emas); }
    .sb-stat-label { margin-top: .75rem; font-size: 1rem; color: rgba(242,244,236,.8); }

    /* ===== Program CSR ===== */

    /* Tab kategori: kartu sejajar rata, ikon di tengah di atas judul (digeser ke samping di layar sempit) */
    .sb-tabs { margin-top: 2.5rem; display: flex; gap: .75rem; padding: .2rem .1rem .6rem; overflow-x: auto; scroll-snap-type: x proximity; scrollbar-width: none; }
    .sb-tabs::-webkit-scrollbar { display: none; }
    @media (min-width: 700px) { .sb-tabs { display: grid; grid-template-columns: repeat(auto-fit, minmax(9.5rem, 1fr)); overflow: visible; padding-bottom: 0; } }
    .sb-tab { flex: none; width: 8rem; scroll-snap-align: start; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .7rem; min-height: 8.5rem; padding: 1.1rem .75rem; border: 1px solid rgba(242,244,236,.2); border-radius: .5rem; background: rgba(242,244,236,.04); font: inherit; font-weight: 700; font-size: .92rem; line-height: 1.25; text-align: center; color: rgba(242,244,236,.82); cursor: pointer; transition: background .2s, border-color .2s, color .2s, transform .2s; }
    @media (min-width: 700px) { .sb-tab { width: auto; } }
    .sb-tab-ico { display: flex; align-items: center; justify-content: center; width: 3.4rem; height: 3.4rem; border-radius: 50%; background: rgba(242,244,236,.08); font-size: 1.7rem; line-height: 1; transition: background .2s; }
    .sb-tab:hover { border-color: rgba(242,244,236,.5); background: rgba(242,244,236,.08); color: var(--krem); }
    .sb-tab[aria-selected="true"] { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
    .sb-tab[aria-selected="true"] .sb-tab-ico { background: rgba(22,50,31,.14); }
    @media (hover: hover) and (prefers-reduced-motion: no-preference) { .sb-tab:hover { transform: translateY(-3px); } }

    /* Tombol panah + penghitung (di kepala panel) */
    .sb-btn { width: 44px; height: 44px; border-radius: 50%; border: 1px solid rgba(242,244,236,.4); background: transparent; color: var(--krem); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background .2s, border-color .2s, color .2s; }
    .sb-btn:hover { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
    .sb-btn svg { width: 20px; height: 20px; }
    .sb-count { min-width: 4.4rem; text-align: center; font-size: .85rem; font-weight: 600; letter-spacing: .04em; color: rgba(242,244,236,.7); }

    /* Panel: kepala kategori (ikon, judul, deskripsi, jumlah kegiatan, panah) */
    .sb-panel[hidden] { display: none; }
    .sb-panel { margin-top: 1.25rem; }
    @media (prefers-reduced-motion: no-preference) { .sb-panel:not([hidden]) { animation: sbIn .35s ease both; } }
    @keyframes sbIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    .sb-panel-head { display: flex; flex-wrap: wrap; align-items: center; gap: 1.25rem 1.5rem; padding: 1.75rem; border: 1px solid rgba(242,244,236,.12); border-left: 3px solid var(--emas); border-radius: .5rem; background: rgba(242,244,236,.05); }
    .sb-panel-icon { flex: none; display: flex; align-items: center; justify-content: center; width: 4rem; height: 4rem; border: 1px solid rgba(227,167,47,.4); border-radius: .5rem; background: rgba(227,167,47,.12); font-size: 1.9rem; line-height: 1; }
    .sb-panel-text { flex: 1 1 18rem; min-width: 0; }
    .sb-panel-text h3 { font-size: clamp(1.6rem, 3vw, 2.4rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
    .sb-panel-text p { margin-top: .75rem; max-width: 44rem; color: rgba(242,244,236,.78); }
    .sb-head-nav { margin-left: auto; display: flex; align-items: center; gap: .6rem; }
    .sb-pill { display: inline-block; margin-top: 1rem; padding: .15rem .8rem; border: 1px solid rgba(242,244,236,.3); border-radius: 99px; font-size: .8rem; font-weight: 600; color: rgba(242,244,236,.8); }

    /* Kartu kegiatan */
    .sb-acts { margin-top: 1.5rem; display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
    @media (min-width: 700px)  { .sb-acts { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1100px) { .sb-acts { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .sb-act { display: flex; flex-direction: column; overflow: hidden; border: 1px solid rgba(242,244,236,.12); border-radius: .5rem; background: rgba(242,244,236,.045); transition: transform .3s, border-color .3s, background .3s; }
    .sb-act-img { display: block; width: 100%; padding: 0; border: 0; aspect-ratio: 16 / 10; overflow: hidden; background: linear-gradient(145deg, var(--hijau-muda), #1d4129); cursor: pointer; }
    .sb-act-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .6s ease; }
    .sb-act-body { display: flex; flex: 1; flex-direction: column; padding: 1.25rem 1.25rem 1.4rem; }
    .sb-act-meta { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .25rem .75rem; font-size: .85rem; color: rgba(242,244,236,.6); }
    .sb-act-body .sb-act-meta span:first-child { font-weight: 600; color: var(--emas); }
    .sb-act h4 { margin-top: .6rem; font-size: 1.25rem; font-weight: 700; letter-spacing: -.01em; line-height: 1.3; }
    .sb-act-story { margin-top: .5rem; font-size: .95rem; color: rgba(242,244,236,.7); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .sb-act-more { align-self: flex-start; margin-top: auto; padding: .9rem 0 .15rem; border: 0; background: none; color: var(--krem); font: inherit; font-weight: 600; font-size: .9rem; cursor: pointer; display: inline-flex; align-items: center; gap: .45rem; }
    .sb-act-more::after { content: ''; width: .9rem; height: 2px; background: var(--emas); transition: width .25s ease; }
    .sb-act-more:hover { color: var(--emas); }
    .sb-act-more:hover::after { width: 1.5rem; }
    @media (hover: hover) and (prefers-reduced-motion: no-preference) {
        .sb-act:hover { transform: translateY(-4px); border-color: rgba(227,167,47,.5); background: rgba(242,244,236,.08); }
        .sb-act:hover .sb-act-img img { transform: scale(1.04); }
    }
    .sb-empty { margin-top: 1.5rem; padding: 2.5rem 1rem; text-align: center; color: rgba(242,244,236,.6); border: 1px solid rgba(242,244,236,.15); border-radius: .5rem; }

    /* Popup cerita kegiatan */
    .sb-modal { position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 1.5rem; background: rgba(5,8,5,.9); overflow-y: auto; }
    .sb-modal[hidden] { display: none; }
    .sb-dialog { position: relative; width: min(100%, 44rem); max-height: 90vh; overflow-y: auto; border: 1px solid rgba(242,244,236,.15); border-radius: .25rem; background: #102a1a; }
    .sb-dialog img { display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: cover; }
    .sb-dialog-body { padding: 1.5rem; }
    .sb-dialog h3 { margin-top: .5rem; font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 700; letter-spacing: -.02em; line-height: 1.2; }
    .sb-dialog-story { margin-top: 1rem; color: rgba(242,244,236,.8); white-space: pre-line; text-align: justify; text-justify: inter-word; hyphens: auto; }
    .sb-close { position: absolute; top: .75rem; right: .75rem; }
    .sb-close.sb-btn { background: rgba(16,42,26,.8); }
</style>

<div class="sb">

    {{-- HERO tanpa foto: latar kontur halus + ikon 3D bumi & daun + tiga angka ringkas --}}
    <header class="sb-hero">
        <svg class="sb-contour" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
            <g fill="none" stroke="rgba(242,244,236,.07)" stroke-width="1.2" transform="translate(1040 380)">
                <ellipse rx="90"  ry="56"  transform="rotate(-22)"/>
                <ellipse rx="170" ry="108" transform="rotate(-20)"/>
                <ellipse rx="250" ry="160" transform="rotate(-24)"/>
                <ellipse rx="330" ry="212" transform="rotate(-19)"/>
                <ellipse rx="410" ry="266" transform="rotate(-23)"/>
                <ellipse rx="490" ry="320" transform="rotate(-18)"/>
                <ellipse rx="570" ry="376" transform="rotate(-22)"/>
                <ellipse rx="650" ry="430" transform="rotate(-20)"/>
                <ellipse rx="730" ry="484" transform="rotate(-24)"/>
            </g>
        </svg>

        <div class="sb-hero-inner">
            <div class="sb-hero-grid">
                <div>
                    <nav class="sb-crumb" aria-label="Breadcrumb">
                        <a href="{{ url('/') }}">Beranda</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Keberlanjutan</span>
                    </nav>
                    <h1 class="sb-title">Komitmen untuk Keberlanjutan</h1>
                    <p class="sb-lead">Menjaga keseimbangan antara produktivitas, lingkungan, dan kesejahteraan masyarakat.</p>
                    <a class="sb-cta" href="#program-csr">
                        Lihat Program CSR
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                    </a>

                    @if(!empty($statistics))
                    <dl class="sb-hero-stats">
                        @foreach(collect($statistics)->take(3) as $stat)
                        <div class="sb-hs">
                            <b>{{ $stat['value'] }}</b>
                            <span>{{ $stat['label'] }}</span>
                        </div>
                        @endforeach
                    </dl>
                    @endif
                </div>

                <div class="sb-stage" id="sbStage" aria-hidden="true">
                    <div class="sb-float">
                        <svg viewBox="0 0 260 230" focusable="false" id="sbIcon">
                            <defs>
                                <clipPath id="sbGlobe"><circle cx="130" cy="100" r="50"/></clipPath>
                                <path id="sbOrbit" d="M-80,0 A80,24 0 1,1 80,0 A80,24 0 1,1 -80,0"/>
                            </defs>

                            {{-- alas isometrik berlapis --}}
                            <g class="sb-d1">
                                <polygon points="30,178 130,208 130,216 30,186" fill="#173320"/>
                                <polygon points="230,178 130,208 130,216 230,186" fill="#10281a"/>
                                <polygon points="130,148 230,178 130,208 30,178" fill="#2f5a3a" stroke="rgba(242,244,236,.35)" stroke-width="1"/>
                                <polygon points="130,160 190,178 130,196 70,178" fill="none" stroke="rgba(227,167,47,.5)" stroke-width="1"/>
                                <ellipse class="sb-a-shadow" cx="130" cy="176" rx="46" ry="9" fill="rgba(0,0,0,.35)"/>
                            </g>

                            {{-- bumi --}}
                            <g class="sb-d2">
                                <circle class="sb-a-glow" cx="130" cy="100" r="62" fill="rgba(227,167,47,.18)"/>
                                <circle cx="130" cy="100" r="50" fill="#2f5a3a" stroke="#f2f4ec" stroke-width="2.5"/>
                                <g clip-path="url(#sbGlobe)">
                                    <path d="M104 86 c4-10 14-12 20-8 c4 3 2 9-3 11 c-3 2-2 7-6 9 c-6 3-14-2-11-12z" fill="#8fb46a"/>
                                    <path d="M136 106 c6-3 14-1 16 5 c2 6-4 12-10 11 c-6-1-10-8-6-16z" fill="#8fb46a"/>
                                    <path d="M116 66 c5-4 12-3 14 1 c-2 5-8 6-14-1z" fill="#8fb46a"/>
                                    <path d="M144 80 c6-4 12 0 12 5 c-2 4-8 4-12-5z" fill="#b9d58a"/>
                                    <ellipse cx="116" cy="82" rx="16" ry="30" fill="rgba(255,255,255,.08)"/>
                                </g>
                            </g>

                            {{-- dua daun yang memeluk bumi --}}
                            <g class="sb-d3">
                                <g class="sb-a-leafl">
                                    <path d="M104 150 C68 142 52 108 60 74 C94 82 114 114 104 150 Z" fill="#f2f4ec"/>
                                    <path d="M104 150 C90 124 78 104 62 80" fill="none" stroke="#2f5a3a" stroke-width="2" stroke-linecap="round"/>
                                </g>
                                <g class="sb-a-leafr">
                                    <path d="M156 150 C192 142 208 108 200 74 C166 82 146 114 156 150 Z" fill="#e3a72f"/>
                                    <path d="M156 150 C170 124 182 104 198 80" fill="none" stroke="#16321f" stroke-width="2" stroke-linecap="round"/>
                                </g>
                            </g>

                            {{-- cincin orbit dengan titik yang mengelilingi bumi --}}
                            <g transform="translate(130 100) rotate(-18)">
                                <g class="sb-d3">
                                    <ellipse rx="80" ry="24" fill="none" stroke="rgba(227,167,47,.55)" stroke-width="1.2" stroke-dasharray="3 5"/>
                                    <circle r="5" fill="#e3a72f">
                                        <animateMotion dur="9s" repeatCount="indefinite"><mpath href="#sbOrbit"/></animateMotion>
                                    </circle>
                                </g>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- PERNYATAAN --}}
    <section class="sb-sec sb-statement">
        <p>
            Setiap keputusan operasional kami berpijak pada pilar-pilar utama ini, demi keberlanjutan
            usaha dan manfaat jangka panjang bagi lingkungan serta masyarakat sekitar.
        </p>
    </section>

    {{-- PILAR (section terang): judul + pengantar di atas, kotak-kotak kecil di bawahnya --}}
    <section class="sb-sec sb-light">
        <div class="sb-pil-head">
            <div>
                <p class="sb-label">Fondasi kami</p>
                <h2 class="sb-h2">Pilar Keberlanjutan</h2>
            </div>
            <p class="sb-p">
                Pilar-pilar ini menjadi pegangan kami dalam setiap langkah, mulai dari menjaga lingkungan
                dan melindungi pekerja hingga membangun hubungan baik dengan masyarakat serta menjalankan usaha secara jujur.
            </p>
        </div>

        <ol class="sb-pillars">
            @foreach($pillars as $pillar)
            <li class="sb-pil">
                <span class="sb-pil-no" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $pillar['title'] }}</h3>
                <p>{{ $pillar['desc'] }}</p>
            </li>
            @endforeach
        </ol>
    </section>

    {{-- ANGKA (pita hijau lebar, tanpa foto) --}}
    <section class="sb-sec sb-band" data-counter-section>
        <p class="sb-label">Pencapaian kami</p>
        <h2 class="sb-h2">Keberlanjutan dalam Angka</h2>
        <p class="sb-p">Sejumlah pencapaian yang mencerminkan konsistensi kami dalam menjalankan praktik berkelanjutan.</p>
        <div class="sb-stats">
            @foreach($statistics as $stat)
            <div>
                <p class="sb-stat-value" data-counter="{{ $stat['value'] }}">{{ $stat['value'] }}</p>
                <p class="sb-stat-label">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- PROGRAM CSR (dari database, dikelola dari admin) --}}
    <section class="sb-sec" id="program-csr">
        <p class="sb-label">Program CSR</p>
        <h2 class="sb-h2">Kontribusi Kami untuk Masyarakat</h2>
        <p class="sb-p">Pilar-pilar utama program tanggung jawab sosial perusahaan yang kami jalankan secara berkelanjutan.</p>

        @if($csrCategories->isNotEmpty())
        <div class="sb-tabs" role="tablist" aria-label="Kategori program CSR">
            @foreach($csrCategories as $index => $category)
            <button type="button" class="sb-tab" role="tab" data-sb-tab
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}" tabindex="{{ $index === 0 ? '0' : '-1' }}">
                @if($category->icon)<span class="sb-tab-ico" aria-hidden="true">{{ $category->icon }}</span>@endif
                <span class="sb-tab-name">{{ $category->title }}</span>
            </button>
            @endforeach
        </div>

        @foreach($csrCategories as $index => $category)
        <div class="sb-panel" data-sb-panel role="tabpanel" @unless($index === 0) hidden @endunless>
            <div class="sb-panel-head">
                @if($category->icon)
                    <span class="sb-panel-icon" aria-hidden="true">{{ $category->icon }}</span>
                @endif
                <div class="sb-panel-text">
                    <h3>{{ $category->title }}</h3>
                    <p>{{ $category->description }}</p>
                    <span class="sb-pill">{{ $category->activities->count() }} kegiatan</span>
                </div>
                @if($csrCategories->count() > 1)
                <div class="sb-head-nav">
                    <button type="button" class="sb-btn" data-sb-nav="-1" aria-label="Program CSR sebelumnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <span class="sb-count">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($csrCategories->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" class="sb-btn" data-sb-nav="1" aria-label="Program CSR selanjutnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
                @endif
            </div>

            @if($category->activities->isNotEmpty())
            <div class="sb-acts">
                @foreach($category->activities as $activity)
                @php $imageUrl = $activity->image ? asset('storage/' . $activity->image) : null; @endphp
                <article class="sb-act"
                         data-title="{{ $activity->title }}" data-date="{{ $activity->date }}"
                         data-location="{{ $activity->location }}" data-story="{{ $activity->story }}"
                         data-image="{{ $imageUrl }}">
                    <button type="button" class="sb-act-img" data-sb-open aria-label="Baca selengkapnya: {{ $activity->title }}">
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" alt="" loading="lazy" onerror="this.style.display='none'">
                        @endif
                    </button>
                    <div class="sb-act-body">
                        <div class="sb-act-meta">
                            <span>{{ $activity->date }}</span>
                            <span>{{ $activity->location }}</span>
                        </div>
                        <h4>{{ $activity->title }}</h4>
                        <p class="sb-act-story">{{ $activity->story }}</p>
                        <button type="button" class="sb-act-more" data-sb-open>Baca selengkapnya</button>
                    </div>
                </article>
                @endforeach
            </div>
            @else
            <p class="sb-empty">Belum ada kegiatan untuk kategori ini.</p>
            @endif
        </div>
        @endforeach

        @else
        <p class="sb-empty">Belum ada kategori CSR yang ditambahkan.</p>
        @endif
    </section>

    {{-- PENUTUP --}}
    <section class="sb-sec">
        <h2 class="sb-h2" style="max-width:24ch">Ingin tahu lebih jauh atau berdiskusi soal program CSR?</h2>
        <p class="sb-p">Ingin tahu lebih jauh tentang komitmen keberlanjutan kami atau berdiskusi soal kerja sama program CSR?</p>
        <a class="sb-link" href="{{ route('contact') }}">Hubungi Tim Kami</a>
    </section>

    {{-- POPUP: satu popup dipakai semua kartu kegiatan --}}
    <div class="sb-modal" id="sbModal" role="dialog" aria-modal="true" aria-labelledby="sbModalTitle" hidden>
        <div class="sb-dialog" lang="id">
            <button type="button" class="sb-btn sb-close" id="sbClose" aria-label="Tutup">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <img id="sbModalImg" src="" alt="">
            <div class="sb-dialog-body">
                <p class="sb-act-meta" style="margin-top:0"><span id="sbModalDate"></span><span id="sbModalLoc"></span></p>
                <h3 id="sbModalTitle"></h3>
                <p class="sb-dialog-story" id="sbModalStory"></p>
            </div>
        </div>
    </div>

</div>

<script>
    // Hero: ikon miring mengikuti kursor (hanya perangkat dengan mouse). Di HP ikon tetap bergerak lewat CSS.
    // Dengan "kurangi gerakan", semua animasi (termasuk titik orbit) dihentikan.
    (function () {
        const stage = document.getElementById('sbStage');
        const icon = document.getElementById('sbIcon');
        if (!stage) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            if (icon && icon.pauseAnimations) icon.pauseAnimations();
            return;
        }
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

    // Tab kategori CSR + tombol panah (di layar sempit, tab aktif digeser ke tengah baris tab; halaman tidak ikut bergulir)
    (function () {
        const tabs = [...document.querySelectorAll('[data-sb-tab]')];
        const panels = [...document.querySelectorAll('[data-sb-panel]')];
        if (!tabs.length) return;
        let cur = 0;

        function show(i) {
            cur = (i + tabs.length) % tabs.length;
            tabs.forEach(function (t, k) {
                t.setAttribute('aria-selected', k === cur ? 'true' : 'false');
                t.tabIndex = k === cur ? 0 : -1;
            });
            panels.forEach(function (p, k) { p.hidden = k !== cur; });

            const row = tabs[cur].parentElement;
            if (row.scrollWidth > row.clientWidth) {
                row.scrollTo({ left: tabs[cur].offsetLeft - (row.clientWidth - tabs[cur].offsetWidth) / 2, behavior: 'smooth' });
            }
        }

        tabs.forEach(function (t, k) {
            t.addEventListener('click', function () { show(k); });
            // Panah kiri/kanan di keyboard berpindah antar tab
            t.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowRight') { e.preventDefault(); show(cur + 1); tabs[cur].focus(); }
                if (e.key === 'ArrowLeft')  { e.preventDefault(); show(cur - 1); tabs[cur].focus(); }
            });
        });
        document.querySelectorAll('[data-sb-nav]').forEach(function (b) {
            b.addEventListener('click', function () { show(cur + Number(b.dataset.sbNav)); });
        });
    })();

    // Popup cerita lengkap kegiatan
    (function () {
        const modal = document.getElementById('sbModal');
        if (!modal) return;
        const img = document.getElementById('sbModalImg');
        const closeBtn = document.getElementById('sbClose');
        let last = null;

        function open(card) {
            img.hidden = !card.dataset.image;
            img.src = card.dataset.image || '';
            img.alt = card.dataset.title;
            document.getElementById('sbModalTitle').textContent = card.dataset.title;
            document.getElementById('sbModalDate').textContent = card.dataset.date;
            document.getElementById('sbModalLoc').textContent = card.dataset.location;
            document.getElementById('sbModalStory').textContent = card.dataset.story;
            last = document.activeElement;
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            closeBtn.focus();
        }
        function close() {
            modal.hidden = true;
            document.body.style.overflow = '';
            if (last) last.focus();
        }

        document.addEventListener('click', function (e) {
            const opener = e.target.closest('[data-sb-open]');
            if (opener) { open(opener.closest('.sb-act')); return; }
            if (e.target === modal || e.target.closest('#sbClose')) close();
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });
    })();

    // Animasi angka saat section masuk layar (dilewati bila "kurangi gerakan")
    document.addEventListener('DOMContentLoaded', function () {
        const section = document.querySelector('[data-counter-section]');
        if (!section || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const counters = [...section.querySelectorAll('[data-counter]')].filter(function (el) {
            return /[\d.,]+/.test(el.dataset.counter);
        });
        counters.forEach(function (el) {
            const raw = el.dataset.counter;
            el.textContent = raw.replace(/[\d.,]+/, '0');
        });

        function run() {
            counters.forEach(function (el) {
                const raw = el.dataset.counter;
                const num = raw.match(/[\d.,]+/)[0];
                const suffix = raw.replace(num, '');
                const target = parseFloat(num.replace(/,/g, ''));
                const start = performance.now(), dur = 1500;
                function tick(now) {
                    const p = Math.min((now - start) / dur, 1);
                    const eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = (p < 1 ? Math.floor(eased * target) : target).toLocaleString('id-ID') + suffix;
                    if (p < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
            });
        }

        const io = new IntersectionObserver(function (entries) {
            if (entries.some(function (e) { return e.isIntersecting; })) { io.disconnect(); run(); }
        }, { threshold: 0.4 });
        io.observe(section);
    });
</script>

@endsection