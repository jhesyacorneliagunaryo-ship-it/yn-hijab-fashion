<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffdada">
    <title>Owner | Yn Hijab Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-light: #ffdada;
            --pink-medium: #ffbdbd;
            --pink-strong: #ff9d9d;
            --ink: #171313;
            --serif: 'Playfair Display', Georgia, serif;
            --sans: 'DM Sans', Arial, sans-serif;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            color: var(--ink);
            background: var(--pink-light);
            font-family: var(--sans);
        }
        a {
            color: inherit;
            text-decoration: none;
        }
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            min-height: 74px;
            padding: 10px 2.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            background: var(--pink-light);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }
        .brand-mark {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: #f0c8cc;
        }
        .brand-name,
        .brand-tagline {
            display: block;
        }
        .brand-name {
            font: 700 16px var(--serif);
        }
        .brand-tagline {
            margin-top: 1px;
            font-size: 9px;
            letter-spacing: .13em;
        }
        .nav {
            position: relative;
            z-index: 101;
            display: flex;
            align-items: center;
            gap: 7px;
            pointer-events: auto;
        }
        .nav a {
            padding: 7px 11px;
            border-radius: 22px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .nav a:hover,
        .nav a.active,
        .login {
            background: var(--pink-strong);
        }
        .login {
            font-size: 10px !important;
        }
        .page-heading {
            padding: 23px 20px 29px;
            text-align: center;
            background: var(--pink-medium);
        }
        .eyebrow {
            margin: 0 0 7px;
            font-size: 11px;
            letter-spacing: .3em;
        }
        .page-heading h1 {
            margin: 0;
            font: 700 clamp(38px, 5.4vw, 52px)/1.1 var(--serif);
        }
        .page-heading > p:last-child {
            margin: 8px 0 0;
            font-size: 13px;
        }
        .founder-layout {
            width: calc(100% - 60px);
            max-width: 1200px;
            min-height: 560px;
            margin: 30px auto 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .founder-photo {
            min-height: 560px;
            overflow: hidden;
            border-radius: 16px 0 0 16px;
        }
        .founder-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .founder-card {
            min-height: 560px;
            padding: clamp(30px, 4vw, 52px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--pink-strong);
            border-radius: 0 16px 16px 0;
        }
        .founder-card .eyebrow {
            margin-bottom: 5px;
        }
        .founder-card h2 {
            margin: 0;
            font: 700 clamp(38px, 5vw, 50px)/1.1 var(--serif);
        }
        .role {
            margin: 7px 0 19px;
            font-size: 13px;
        }
        .divider {
            width: 52px;
            height: 1px;
            margin-bottom: 12px;
            background: var(--ink);
        }
        .description {
            max-width: 380px;
            margin: 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .stats {
            position: relative;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-top: 16px;
        }
        .stat {
            min-height: 134px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: var(--pink-light);
        }
        .stat:nth-child(1) {
            border-radius: 18px 18px 0 0;
        }
        .stat:nth-child(2) {
            border-radius: 18px 18px 0 0;
        }
        .stat:nth-child(3) {
            border-radius: 0 0 18px 18px;
        }
        .stat:nth-child(4) {
            border-radius: 0 0 18px 18px;
        }
        .stat strong {
            font-size: 20px;
        }
        .stat span {
            margin-top: 5px;
            font-size: 12px;
        }
        .stats::after {
            content: "✦";
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 1;
            color: var(--pink-strong);
            font-size: 25px;
            transform: translate(-50%, -50%);
        }
        .color-dots {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 12px;
        }
        .color-dot {
            width: 42px;
            height: 42px;
            border-radius: 50%;
        }
        .dot-green {
            background: #58b36b;
        }
        .dot-purple {
            background: #d65ac7;
        }
        .dot-black {
            background: #000;
        }
        .dot-red {
            background: #e52d36;
        }
        .site-footer {
            min-height: 250px;
            margin-top: 62px;
            padding: 40px 4% 18px;
            background: var(--pink-strong);
        }
        .footer-grid {
            max-width: 1200px;
            min-height: 190px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.7fr 1fr 1fr 1.1fr;
            gap: 32px;
        }
        .footer-brand h2 {
            margin: 0 0 10px;
            font: 700 28px var(--serif);
        }
        .footer-brand p,
        .footer-column p {
            margin: 0;
            font-size: 13px;
            line-height: 1.4;
        }
        .footer-column h3 {
            margin: 8px 0 7px;
            font-size: 16px;
        }
        .footer-column a {
            display: block;
            margin: 3px 0;
            font-size: 13px;
        }
        .copyright {
            padding-top: 18px;
            border-top: 1px solid rgba(38, 25, 27, .35);
            text-align: center;
            font-size: 12px;
        }
        @media (max-width: 760px) {
            .site-header {
                padding: 10px 5%;
                flex-wrap: wrap;
            }
            .brand-name {
                font-size: 15px;
            }
            .nav {
                gap: 2px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }
            .nav a {
                padding: 6px 7px;
                font-size: 10px;
            }
            .page-heading {
                padding: 28px 15px 32px;
            }
            .founder-layout {
                width: 90%;
                min-height: 0;
                margin-top: 18px;
                grid-template-columns: 1fr;
            }
            .founder-photo {
                height: min(115vw, 520px);
                min-height: 0;
                border-radius: 16px 16px 0 0;
            }
            .founder-card {
                min-height: 0;
                padding: 28px 24px;
                border-radius: 0 0 16px 16px;
            }
            .founder-card h2 {
                font-size: 40px;
            }
            .stat {
                min-height: 105px;
            }
            .site-footer {
                margin-top: 40px;
                padding: 30px 6% 18px;
            }
            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
                padding-bottom: 24px;
            }
            .footer-brand h2 {
                font-size: 22px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/site-nav.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings['brand_name'] }} — Beranda">
            <span class="brand-mark" aria-hidden="true"></span>
            <span>
                <strong class="brand-name">{{ $siteSettings['brand_name'] }}</strong>
                <small class="brand-tagline">{{ $siteSettings['brand_tagline'] }}</small>
            </span>
        </a>
        <nav class="nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('collection') }}">Collection</a>
            <a href="{{ route('why-us') }}">Why Us</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a class="active" href="{{ route('owner') }}">Owner</a>
        </nav>
    </header>
    <main>
        <section class="page-heading">
            <p class="eyebrow">FOUNDER</p>
            <h1>Meet Our Founder</h1>
            <p>The Woman Behind YN Hijab Fashion.</p>
        </section>
        <section class="founder-layout">
            <div class="founder-photo">
                @php($owner = $contents['owner'] ?? null)
                @if($owner && $owner->image)
                    <img src="{{ str_starts_with($owner->image, 'images/') ? asset($owner->image) : asset('storage/'.$owner->image) }}" alt="{{ $owner->title }}">
                @else
                    <img src="{{ asset('images/yn/owner-collage.jpg') }}" alt="Founder YN Hijab Fashion">
                @endif
            </div>
            <div class="founder-card">
                <p class="eyebrow">FOUNDER</p>
                <h2>{{ $owner->title ?? 'Min Yoongi' }}</h2>
                <p class="role">{{ $owner->subtitle ?? 'Founder & Creative Director' }}</p>
                <div class="divider"></div>
                <p class="description">
                    {{ $owner->body ?? 'YN Hijab Fashion hadir dari sebuah mimpi sederhana, yaitu menghadirkan hijab premium yang mampu memberikan rasa percaya diri kepada setiap muslimah. Kami percaya bahwa kesederhanaan dapat menciptakan keanggunan yang abadi.' }}
                </p>
                <div class="stats">
                    <div class="stat">
                        <strong>150+</strong>
                        <span>Happy Customers</span>
                    </div>
                    <div class="stat">
                        <strong>100%</strong>
                        <span>Premium Quality</span>
                    </div>
                    <div class="stat">
                        <strong>3+</strong>
                        <span>Years Experience</span>
                    </div>
                    <div class="stat">
                        <strong>★★★★★</strong>
                        <span>Customer Rating</span>
                    </div>
                </div>
                <div class="color-dots" aria-label="Warna identitas">
                    <span class="color-dot dot-green"></span>
                    <span class="color-dot dot-purple"></span>
                    <span class="color-dot dot-black"></span>
                    <span class="color-dot dot-red"></span>
                </div>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <h2>Yn Hijab Fashion</h2>
                <p>Elegance In Every Thread.<br>Premium hijab crafted for<br>confidence and comfort.</p>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('collection') }}">Collection</a>
                <a href="{{ url('/#gallery') }}">Gallery</a>
                <a href="{{ route('owner') }}">Owner</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="footer-column">
                <h3>Follow Us</h3>
                @if(isset($contents['contact_instagram']))<a href="{{ $contents['contact_instagram']->url }}">Instagram</a>@endif
                @if(isset($contents['contact_whatsapp']))<a href="{{ $contents['contact_whatsapp']->url }}">WhatsApp</a>@endif
                @if(isset($contents['contact_tiktok']))<a href="{{ $contents['contact_tiktok']->url }}">TikTok</a>@endif
                <a href="mailto:ynhijabfashion@gmail.com">Email</a>
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <p>ynhijabfashion@gmail.com</p>
                <p>+62 812-3456-7890</p>
            </div>
        </div>
        <div class="copyright">
            © {{ date('Y') }} YN Hijab Fashion. All Rights Reserved.
        </div>
    </footer>
</body>
</html>
