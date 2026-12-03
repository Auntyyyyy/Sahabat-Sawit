<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Kode Pemulihan - PT. Sahabat Sawit Rokan Sejahtera</title>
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

        .card { width: min(560px, 100%); padding: 2.25rem 2.25rem 2rem; background: var(--krem); color: var(--hijau); border-radius: .5rem; box-shadow: 0 30px 70px rgba(0,0,0,.4); }
        .card h1 { margin: 0 0 .25rem; font-size: 1.7rem; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
        .subtitle { margin: 0 0 1.25rem; font-size: .92rem; color: rgba(22,50,31,.65); }
        .notice { margin: 0 0 1.25rem; padding: .75rem 1rem; border-left: 3px solid var(--emas); border-radius: .25rem; background: #fff7e0; color: #5c4200; font-size: .9rem; }
        .notice ul { margin: .4rem 0 0; padding-left: 1.1rem; }

        .codes { list-style: none; margin: 0 0 1.25rem; padding: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
        .codes li { padding: .6rem .8rem; border: 1px dashed rgba(22,50,31,.4); border-radius: .25rem; background: #fff; text-align: center; }
        .kode { font-family: ui-monospace, "SFMono-Regular", Consolas, "Liberation Mono", monospace; font-size: 1.05rem; font-weight: 700; letter-spacing: .06em; }

        .actions { display: flex; flex-wrap: wrap; gap: .6rem; margin: 0 0 1.25rem; }
        .btn { display: inline-block; padding: .7rem 1.4rem; border: 1px solid var(--hijau); border-radius: .25rem; background: var(--hijau); color: var(--krem); font: inherit; font-weight: 600; font-size: .92rem; cursor: pointer; transition: background .2s, border-color .2s, color .2s; }
        .btn:hover:not(:disabled) { background: var(--hijau-muda); border-color: var(--hijau-muda); }
        .btn:focus-visible { outline: 3px solid var(--hijau-muda); outline-offset: 3px; }
        .btn-ghost { background: transparent; color: var(--hijau); }
        .btn-ghost:hover:not(:disabled) { background: var(--emas); border-color: var(--emas); color: var(--hijau); }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        .btn-block { display: block; width: 100%; }

        .konfirmasi { display: flex; align-items: flex-start; gap: .6rem; margin: 0 0 1rem; font-size: .92rem; }
        .konfirmasi input { margin-top: .3rem; accent-color: var(--hijau-muda); }

        @media (max-width: 480px) { .codes { grid-template-columns: minmax(0, 1fr); } }

        @media print {
            html, body { background: #fff; color: #000; }
            .page { display: block; min-height: 0; padding: 0; }
            .card { width: 100%; box-shadow: none; background: #fff; }
            .brand-row, .actions, .konfirmasi, #lanjut { display: none !important; }
        }
    </style>
</head>
<body>
<div class="page">

    <div class="brand-row">
        <img src="{{ asset('images/logoaja.png') }}" alt="Logo PT. Sahabat Sawit Rokan Sejahtera">
        <div><strong>Sahabat Sawit</strong><span>Rokan Sejahtera</span></div>
    </div>

    <main class="card">
        <h1>Simpan Kode Pemulihan</h1>
        <p class="subtitle">Akun: {{ auth()->user()->username ?? auth()->user()->name }}</p>

        <div class="notice">
            <strong>Kode ini hanya tampil satu kali.</strong>
            <ul>
                <li>Jika lupa password, Anda membutuhkan salah satu kode ini untuk membuat password baru.</li>
                <li>Setiap kode hanya bisa dipakai satu kali.</li>
                <li>Cetak atau catat, lalu simpan di tempat aman. Jangan difoto di perangkat bersama.</li>
            </ul>
        </div>

        <ol class="codes">
            @foreach ($kode as $k)
                <li><span class="kode">{{ $k }}</span></li>
            @endforeach
        </ol>

        <div class="actions">
            <button type="button" class="btn btn-ghost" id="cetak">Cetak</button>
            <button type="button" class="btn btn-ghost" id="salin">Salin semua</button>
        </div>

        <label class="konfirmasi">
            <input type="checkbox" id="sudah">
            <span>Saya sudah menyimpan kode-kode ini di tempat yang aman.</span>
        </label>

        <button type="button" class="btn btn-block" id="lanjut" data-href="{{ route('admin.login') }}" disabled>Lanjut ke dashboard</button>
    </main>

</div>

<script>
    (function () {
        var cek = document.getElementById('sudah');
        var lanjut = document.getElementById('lanjut');
        var salin = document.getElementById('salin');

        document.getElementById('cetak').addEventListener('click', function () { window.print(); });

        cek.addEventListener('change', function () { lanjut.disabled = !cek.checked; });
        lanjut.addEventListener('click', function () { window.location.href = lanjut.getAttribute('data-href'); });

        salin.addEventListener('click', function () {
            var teks = Array.prototype.map.call(document.querySelectorAll('.kode'), function (el) {
                return el.textContent.trim();
            }).join('\n');

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(teks).then(function () {
                    salin.textContent = 'Tersalin';
                    setTimeout(function () { salin.textContent = 'Salin semua'; }, 2000);
                });
            }
        });
    })();
</script>
</body>
</html>