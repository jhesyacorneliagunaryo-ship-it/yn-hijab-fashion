<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ff9d9d">
    <title>Dashboard Admin — Yn Hijab Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --canvas: #fbf1f2;
            --surface: #fffdfc;
            --surface-pink: #f5e3e5;
            --pink: #D58A94;
            --pink-dark: #925660;
            --pink-light: #f0d0d3;
            --ink: #35272a;
            --muted: #816f70;
            --line: #ead2d4;
            --serif: 'Playfair Display', Georgia, serif;
            --sans: 'DM Sans', Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        html { min-height: 100%; }
        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 100% 0%, #efd5d8 0, transparent 31rem),
                var(--canvas);
            font-family: var(--sans);
        }
        a { color: inherit; }
        .topbar {
            min-height: 76px;
            padding: 14px clamp(20px, 6vw, 88px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: rgba(255, 252, 252, .92);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-mark {
            width: 42px; height: 42px; display: grid; place-items: center;
            border-radius: 50%; background: var(--pink-light); color: var(--pink-dark);
            font-size: 20px; box-shadow: inset 0 0 0 1px #e8bfc4;
        }
        .brand-name { font: 700 19px var(--serif); }
        .topbar {
            position: fixed; inset: 0 auto 0 0; z-index: 10; width: 250px; min-height: 100vh;
            padding: 25px 18px; display: flex; flex-direction: column; align-items: stretch; justify-content: flex-start;
            background: rgba(255, 247, 245, .97); border-right: 1px solid var(--line); border-bottom: 0;
        }
        .side-nav { display: grid; gap: 9px; margin-top: 42px; }
        .side-nav a {
            display: flex; align-items: center; gap: 12px; min-height: 48px; padding: 0 14px;
            border-radius: 14px; color: var(--ink); text-decoration: none; font-size: 14px; font-weight: 600;
            transition: background .2s ease, transform .2s ease;
        }
        .side-nav a:hover, .side-nav a.active { background: #f9c2c3; }
        .side-icon { width: 22px; text-align: center; font-size: 18px; color: var(--pink-dark); }
        main { width: min(1080px, calc(100% - 310px)); margin: 58px 30px 72px 280px; }
        .welcome {
            position: relative; overflow: hidden; padding: clamp(28px, 5vw, 50px);
            border: 1px solid #e9cdd1; border-radius: 28px;
            background: linear-gradient(115deg, #fffdfc 4%, #f4dfe1 100%);
            box-shadow: 0 20px 55px rgba(102, 62, 66, .07);
        }
        .welcome::after {
            content: '✿'; position: absolute; right: 6%; top: 50%; transform: translateY(-50%) rotate(-13deg);
            color: rgba(161, 91, 102, .15); font-size: clamp(115px, 20vw, 220px); line-height: 1;
            pointer-events: none;
        }
        .eyebrow { position: relative; z-index: 1; margin: 0 0 12px; color: var(--pink-dark); font-size: 10px; font-weight: 700; letter-spacing: .28em; }
        h1 { position: relative; z-index: 1; margin: 0; font: 700 clamp(38px, 6vw, 58px)/1.12 var(--serif); letter-spacing: -.035em; }
        .intro { position: relative; z-index: 1; max-width: 510px; margin: 14px 0 0; color: var(--muted); font-size: 14px; line-height: 1.8; }
        .section-title { margin: 38px 0 16px; display: flex; align-items: end; justify-content: space-between; gap: 12px; }
        .section-title h2 { margin: 0; font: 600 25px var(--serif); }
        .section-title p { margin: 0; color: var(--muted); font-size: 12px; }
        .cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .card {
            position: relative; min-height: 250px; padding: 27px;
            border: 1px solid var(--line); border-radius: 22px; background: var(--surface);
            box-shadow: 0 12px 34px rgba(102, 62, 66, .045); transition: transform .22s, box-shadow .22s;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(102, 62, 66, .09); }
        .card-top { display: flex; justify-content: space-between; align-items: flex-start; }
        .symbol {
            width: 50px; height: 50px; display: grid; place-items: center; border-radius: 16px;
            background: var(--surface-pink); color: var(--pink-dark); font-size: 25px;
        }
        .card-index { color: #a77a80; font-size: 11px; letter-spacing: .12em; }
        .card h3 { margin: 20px 0 8px; font: 600 24px var(--serif); }
        .card p { max-width: 420px; margin: 0; color: var(--muted); font-size: 13px; line-height: 1.75; }
        .card-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 20px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 41px; padding: 0 16px; border: 1px solid transparent; border-radius: 24px;
            background: var(--pink); color: #38272a; text-decoration: none;
            font-size: 12px; font-weight: 700; transition: .2s ease;
        }
        .btn:hover { background: #bd707b; transform: translateY(-1px); }
        .btn-secondary { background: #fff9f8; border-color: #e5c2c6; color: #78575b; }
        .btn-secondary:hover { background: #f3dddd; }

        footer { margin-left: 250px; padding: 0 20px 28px; color: #9a8586; text-align: center; font-size: 11px; }
        :focus-visible { outline: 3px solid #b86975; outline-offset: 3px; }
        @media (max-width: 650px) {
            .topbar { position: static; width: auto; min-height: 0; padding: 16px; border-right: 0; border-bottom: 1px solid var(--line); }
            .side-nav { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px; margin-top: 22px; }
            .side-nav a { min-height: 42px; padding: 0 10px; font-size: 13px; }
            .brand-name { font-size: 16px; }
            .brand-mark { width: 38px; height: 38px; }
            main { width: min(100% - 28px, 520px); margin: 25px auto 44px; }
            .welcome { border-radius: 22px; }
            .welcome::after { right: -4%; top: 26%; font-size: 130px; }
            .intro { max-width: 390px; font-size: 13px; }
            footer { margin-left: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition: none !important; }
        }

        /* Palet dashboard disamakan dengan palet yang dipakai halaman Home. */
        :root {
            --canvas: #ffdada;
            --surface: #ffe7e5;
            --surface-pink: #ffbdbd;
            --pink: #ff9d9d;
            --pink-dark: #a74f5a;
            --pink-light: #ffe9e7;
            --ink: #26191b;
            --muted: #735c5e;
            --line: #f0b5b5;
        }
        body { background: #fff0ee; }
        .topbar { background: rgba(255, 218, 218, .97); }
        .brand-mark { background: #ffe9e7; }
        .welcome {
            border-color: #f0b5b5;
            background: linear-gradient(120deg, #ffdada 0%, #ff9d9d 100%);
        }
        .welcome::after { color: rgba(167, 79, 90, .13); }
        .card { background: #ffe7e5; border-color: #f0b5b5; }
        .symbol { background: #ffbdbd; color: #a74f5a; }
        .btn { background: #ff9d9d; color: #26191b; }
        .btn:hover { background: #ee9299; }
        .btn-secondary { background: #ffe9e7; border-color: #f0b5b5; color: #a74f5a; }
        .btn-secondary:hover { background: #ffc3c3; }
        footer { padding: 23px 20px; color: #26191b; background: #ff9d9d; }
        @media (max-width: 650px) { footer { margin-left: 0; } }
        .success { margin: 0 0 20px; padding: 12px; border-radius: 10px; background: #e6f4e9; color: #23613b; }
        .activity-section { margin-top: 34px; }
        .activity-list { list-style: none; margin: 0; padding: 0; border: 1px solid #f0b5b5; border-radius: 20px; background: #ffe7e5; overflow: hidden; }
        .activity-list li { display: flex; align-items: flex-start; gap: 13px; padding: 16px 20px; border-bottom: 1px solid #f0b5b5; }
        .activity-list li:last-child { border-bottom: 0; }
        .activity-dot { flex: 0 0 10px; width: 10px; height: 10px; margin-top: 5px; border-radius: 50%; background: #ff9d9d; box-shadow: 0 0 0 4px #ffe9e7; }
        .activity-copy { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 18px; width: 100%; }
        .activity-copy strong { font-size: 13px; font-weight: 600; }
        .activity-copy time, .activity-empty { color: #735c5e; font-size: 12px; }
        .activity-empty { padding: 20px; border: 1px solid #f0b5b5; border-radius: 18px; background: #ffe7e5; }
</style>
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ url('/admin/dashboard') }}">
        <span class="brand-mark" aria-hidden="true">✿</span>
        <span><span class="brand-name">Yn Hijab Fashion</span></span>
    </a>
    <nav class="side-nav" aria-label="Menu admin">
        <a class="active" href="{{ route('admin.dashboard') }}"><span class="side-icon">⌂</span>Dashboard</a>
        <a href="{{ url('/admin/products') }}"><span class="side-icon">✿</span>Kelola Produk</a>
                <a href="{{ route('admin.content.index') }}"><span class="side-icon">▤</span>Konten Halaman</a>
        <a href="{{ route('admin.settings.edit') }}"><span class="side-icon">⚙</span>Pengaturan Tampilan</a>
        <a href="{{ route('admin.account.edit') }}"><span class="side-icon">♡</span>Profil Admin</a>
    </nav>
</header>

<main>
    @if(session('success'))<p class="success" role="status">{{ session('success') }}</p>@endif
    <section class="welcome">

        <h1>Welcome Back.</h1>
        <p class="intro">Selamat datang di dashboard Yn Hijab Fashion. Kelola produk dan konten website kamu dari satu tempat.</p>
    </section>

    <p class="intro">Gunakan menu di samping untuk mengelola produk, konten setiap halaman, atau profil admin.</p>

    <section class="activity-section" aria-labelledby="activity-heading">
        <div class="section-title">
            <h2 id="activity-heading">Riwayat Perubahan</h2>
            <p>Aktivitas admin terbaru</p>
        </div>
        @if(isset($activities) && $activities->isNotEmpty())
            <ol class="activity-list">
                @foreach($activities as $activity)
                    <li>
                        <span class="activity-dot" aria-hidden="true"></span>
                        <div class="activity-copy">
                            <strong>{{ $activity->description }}</strong>
                            <time datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->format('d M Y, H:i') }}</time>
                        </div>
                    </li>
                @endforeach
            </ol>
        @else
            <p class="activity-empty">Belum ada perubahan yang tercatat.</p>
        @endif
    </section>
</main>

</body>
</html>
