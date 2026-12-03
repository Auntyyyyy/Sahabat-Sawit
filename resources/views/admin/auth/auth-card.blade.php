{{-- Kartu login admin (gaya disamakan dengan website: hijau tua, huruf tegas, tanpa efek timbul).
     Dipakai oleh login.blade.php. Tidak ada pendaftaran: akun dibuat oleh administrator. --}}

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap');

    :root {
        --hijau: #16321f;
        --hijau-muda: #2f5a3a;
        --emas: #e3a72f;
        --krem: #f2f4ec;
    }
    * { box-sizing: border-box; }
    html, body { margin: 0; min-height: 100%; background: var(--hijau); font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--krem); line-height: 1.6; }

    .auth-page { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1.5rem; padding: 2rem 1rem; }

    .brand-row { display: flex; align-items: center; justify-content: center; gap: .7rem; }
    .brand-row img { height: 46px; width: auto; display: block; }
    .brand-row strong { display: block; font-size: 1rem; font-weight: 800; letter-spacing: -.01em; line-height: 1.2; color: var(--krem); }
    .brand-row span { display: block; font-size: .75rem; color: rgba(242,244,236,.65); }

    /* ===== Kartu: form di kiri, panel gelap berfoto di kanan ===== */
    .auth-card { display: grid; grid-template-columns: minmax(0, 3fr) minmax(0, 2fr); width: min(900px, 100%); min-height: 540px; background: var(--krem); border-radius: .5rem; overflow: hidden; box-shadow: 0 30px 70px rgba(0,0,0,.4); }

    /* ===== Panel form ===== */
    .pane { display: flex; flex-direction: column; justify-content: center; justify-content: safe center; padding: 2.5rem 3.5rem; color: var(--hijau); }
    .pane h2 { margin: 0 0 .25rem; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; color: var(--hijau); }
    .subtitle { margin: 0 0 1.6rem; font-size: .92rem; color: rgba(22,50,31,.65); }

    .field { margin-bottom: 1rem; }
    .field label { display: block; margin: 0 0 .4rem; font-size: .85rem; font-weight: 600; color: var(--hijau); }
    .field input { width: 100%; padding: .75rem .9rem; border: 1px solid rgba(22,50,31,.3); border-radius: .25rem; background: #fff; font: inherit; font-size: .95rem; color: var(--hijau); transition: border-color .2s; }
    .field input:hover { border-color: rgba(22,50,31,.55); }
    .field input:focus-visible { outline: 2px solid var(--hijau-muda); outline-offset: 2px; border-color: var(--hijau-muda); }
    .remember-row { display: flex; align-items: center; gap: .5rem; margin: 0 0 1.25rem; font-size: .9rem; color: rgba(22,50,31,.75); }
    .remember-row input { accent-color: var(--hijau-muda); }

    .btn { display: inline-block; padding: .8rem 2rem; border: 1px solid var(--hijau); border-radius: .25rem; background: var(--hijau); color: var(--krem); font: inherit; font-weight: 600; font-size: .95rem; text-decoration: none; cursor: pointer; transition: background .2s, border-color .2s, transform .15s; }
    .btn:hover { background: var(--hijau-muda); border-color: var(--hijau-muda); }
    .btn:active { transform: scale(.98); }
    .btn:focus-visible { outline: 3px solid var(--hijau-muda); outline-offset: 3px; }
    .btn-block { display: block; width: 100%; margin-top: .4rem; }

    .alert-box { margin-bottom: 1rem; padding: .75rem 1rem; border-left: 3px solid #b3261e; border-radius: .25rem; background: #fdecea; color: #7a1a14; font-size: .88rem; }
    .alert-box ul { margin: 0; padding-left: 1.1rem; }

    .help { margin: 1.25rem 0 0; text-align: center; font-size: .9rem; color: rgba(22,50,31,.7); }
    .help a { font-weight: 600; color: var(--hijau); text-decoration: underline; text-decoration-color: var(--emas); text-underline-offset: 3px; }

    /* ===== Panel gelap (hanya tampil di layar lebar) ===== */
    .aside { position: relative; isolation: isolate; display: flex; flex-direction: column; justify-content: space-between; padding: 2rem; overflow: hidden; background: linear-gradient(145deg, var(--hijau-muda), var(--hijau)); }
    .aside-bg { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; opacity: .4; }
    .aside::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(0deg, rgba(15,36,23,.88) 0%, rgba(15,36,23,.4) 100%); }
    .aside-copy { text-align: center; padding: 0 .5rem 1.5rem; }
    .aside-copy h2 { margin: 0; font-size: clamp(1.6rem, 2.6vw, 2.2rem); font-weight: 800; line-height: 1.05; letter-spacing: -.03em; color: var(--krem); }
    .aside-copy p { margin: 0 auto; max-width: 240px; font-size: .92rem; line-height: 1.6; color: rgba(242,244,236,.78); }
    .bar { display: block; width: 40px; height: 3px; margin: 1rem auto; background: var(--emas); }

    .mobile-only { display: none; }

    @media (max-width: 820px) {
        .auth-card { grid-template-columns: minmax(0, 1fr); min-height: 0; }
        .aside { display: none; }
        .pane { padding: 2rem 1.5rem; }
        .brand-row.mobile-only { display: flex; }
    }
    @media (prefers-reduced-motion: reduce) {
        .btn { transition: none; }
    }
</style>

<div class="auth-page">

    <div class="brand-row mobile-only">
        <img src="{{ asset('images/logoaja.png') }}" alt="Logo PT. Sahabat Sawit Rokan Sejahtera">
        <div><strong>Sahabat Sawit</strong><span>Rokan Sejahtera</span></div>
    </div>

    <div class="auth-card">

        {{-- Form login --}}
        <section class="pane">
            <h2>Masuk ke Panel Admin</h2>
            <p class="subtitle">Khusus untuk tim internal yang berwenang</p>
            
            @if (session('status'))
                <div class="alert-box" role="status" style="border-left-color: #2f5a3a; background: #e8f3ea; color: #16321f;">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-box" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="field">
                    <label for="login-username">Username</label>
                    <input type="text" id="login-username" name="username" value="{{ old('username') }}" autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" required autofocus>
                </div>
                <div class="field">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" autocomplete="current-password" required>
                </div>
                <div class="remember-row">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-block">Masuk</button>
            </form>

<p class="help"><a href="{{ route('admin.password.forgot') }}">Lupa password?</a></p>        </section>

        {{-- Panel gelap berfoto --}}
        <aside class="aside">
            <img class="aside-bg" src="{{ asset('images/herotentang.png') }}" alt="" onerror="this.style.display='none'">

            <div class="brand-row">
                <img src="{{ asset('images/logoaja.png') }}" alt="Logo PT. Sahabat Sawit Rokan Sejahtera">
                <div><strong>Sahabat Sawit</strong><span>Rokan Sejahtera</span></div>
            </div>

            <div class="aside-copy">
                <h2>Panel Internal</h2>
                <span class="bar"></span>
                <p>Akses akun dikelola oleh administrator perusahaan.</p>
            </div>
        </aside>

    </div>
</div>