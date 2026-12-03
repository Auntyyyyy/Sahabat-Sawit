<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Lupa Password - PT. Sahabat Sawit Rokan Sejahtera</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap');

        :root { --hijau: #16321f; --hijau-muda: #2f5a3a; --emas: #e3a72f; --krem: #f2f4ec; }
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; background: var(--hijau); font-family: "Bricolage Grotesque", system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--krem); line-height: 1.6; }

        .page { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1.5rem; padding: 2rem 1rem; }
        .brand-row { display: flex; align-items: center; justify-content: center; gap: .7rem; }
        .brand-row img { height: 46px; width: auto; display: block; }
        .brand-row strong { display: block; font-size: 1rem; font-weight: 800; letter-spacing: -.01em; line-height: 1.2; }
        .brand-row span { display: block; font-size: .75rem; color: rgba(242,244,236,.65); }

        .card { width: min(480px, 100%); padding: 2.25rem 2.25rem 2rem; background: var(--krem); color: var(--hijau); border-radius: .5rem; box-shadow: 0 30px 70px rgba(0,0,0,.4); }
        .card h1 { margin: 0 0 .25rem; font-size: 1.7rem; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
        .subtitle { margin: 0 0 1.25rem; font-size: .92rem; color: rgba(22,50,31,.65); }

        .field { margin-bottom: 1rem; }
        .field label { display: block; margin: 0 0 .4rem; font-size: .85rem; font-weight: 600; }
        .field input { width: 100%; padding: .75rem .9rem; border: 1px solid rgba(22,50,31,.3); border-radius: .25rem; background: #fff; font: inherit; font-size: .95rem; color: var(--hijau); transition: border-color .2s; }
        .field input:hover { border-color: rgba(22,50,31,.55); }
        .field input:focus-visible { outline: 2px solid var(--hijau-muda); outline-offset: 2px; border-color: var(--hijau-muda); }
        .field input.kode { font-family: ui-monospace, "SFMono-Regular", Consolas, "Liberation Mono", monospace; letter-spacing: .06em; text-transform: uppercase; }
        .hint { margin: .4rem 0 0; font-size: .8rem; color: rgba(22,50,31,.6); }
        .error { margin: .4rem 0 0; font-size: .85rem; color: #b3261e; }

        .btn { display: block; width: 100%; margin-top: .4rem; padding: .8rem 2rem; border: 1px solid var(--hijau); border-radius: .25rem; background: var(--hijau); color: var(--krem); font: inherit; font-weight: 600; font-size: .95rem; cursor: pointer; transition: background .2s, border-color .2s; }
        .btn:hover { background: var(--hijau-muda); border-color: var(--hijau-muda); }
        .btn:focus-visible { outline: 3px solid var(--hijau-muda); outline-offset: 3px; }

        .help { margin: 1.25rem 0 0; text-align: center; font-size: .9rem; color: rgba(22,50,31,.7); }
        .help a { font-weight: 600; color: var(--hijau); text-decoration: underline; text-decoration-color: var(--emas); text-underline-offset: 3px; }
    </style>
</head>
<body>
<div class="page">

    <div class="brand-row">
        <img src="{{ asset('images/logoaja.png') }}" alt="Logo PT. Sahabat Sawit Rokan Sejahtera">
        <div><strong>Sahabat Sawit</strong><span>Rokan Sejahtera</span></div>
    </div>

    <main class="card">
        <h1>Lupa Password</h1>
        <p class="subtitle">Gunakan salah satu kode pemulihan yang Anda simpan untuk membuat password baru.</p>

        <form method="POST" action="{{ route('admin.password.forgot.store') }}" autocomplete="off">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" autocapitalize="none" autocorrect="off" spellcheck="false" required autofocus>
                @error('username') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="kode">Kode pemulihan</label>
                <input type="text" id="kode" name="kode" class="kode" placeholder="XXXXX-XXXXX" autocapitalize="characters" autocorrect="off" spellcheck="false" required>
                <p class="hint">Satu kode hanya bisa dipakai sekali.</p>
                @error('kode') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password_baru">Password baru</label>
                <input type="password" id="password_baru" name="password_baru" autocomplete="new-password" required>
                <p class="hint">Minimal {{ $minimal }} karakter. Jangan memuat username atau nama perusahaan.</p>
                @error('password_baru') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password_baru_confirmation">Ulangi password baru</label>
                <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn">Simpan password baru</button>
        </form>

        <p class="help"><a href="{{ route('admin.login') }}">Kembali ke halaman login</a></p>
        <p class="help">Kode pemulihan hilang atau habis? Hubungi administrator.</p>
    </main>

</div>
</body>
</html>