
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffdada">
    <title>Contact | Yn Hijab Fashion</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #FFDADA;
            color: #26191b;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 5%;
            background: #ffdada;
        }

        .logo {
            color: #26191b;
            text-decoration: none;
            font-weight: bold;
            font-size: 22px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        nav a {
            text-decoration: none;
            color: #26191b;
            padding: 10px 13px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
        }

        nav a:hover, nav a.active {
            background: #EE9299;
        }

        main {
            max-width: 900px;
            margin: auto;
            padding: 65px 5%;
            text-align: center;
        }

        h1 {
            color: #26191b;
            font-size: 42px;
        }

        .intro {
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .contacts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .contact-card {
            padding: 28px 18px;
            background: #FFC3C3;
            border-radius: 18px;
        }

        .contact-card h2 {
            color: #EE9299;
        }

        .contact-card a {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 18px;
            border-radius: 25px;
            background: #EE9299;
            color: #26191b;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #ffdada;
        }

        @media (max-width: 600px) {
            header { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 32px; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/site-nav.css') }}">
</head>

<body>
<header>
    <a class="logo" href="{{ route('home') }}">{{ $siteSettings['brand_name'] }}</a>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('collection') }}">Collection</a>
        <a href="{{ route('why-us') }}">Why Us</a>
        <a class="active" href="{{ route('contact') }}">Contact</a>
        <a href="{{ route('owner') }}">Owner</a>
    </nav>
</header>

<main>
    <h1>{{ $contents['contact_intro']->title ?? 'Contact Us' }}</h1>

    <p class="intro">
        {{ $contents['contact_intro']->body ?? 'Yuk, terhubung dengan Yn Hijab Fashion melalui media sosial kami! Klik pilihan di bawah untuk mengunjungi akun kami.' }}
    </p>

    <div class="contacts">
        @foreach(['contact_instagram', 'contact_tiktok', 'contact_whatsapp'] as $section)
            @php($contact = $contents[$section] ?? null)
            @if($contact)
            <div class="contact-card">
                <h2>{{ $contact->title }}</h2>
                <p>{{ $contact->subtitle }}</p>
                <a href="{{ $contact->url ?: '#' }}" target="_blank" rel="noopener noreferrer">{{ $contact->body }}</a>
            </div>
            @endif
        @endforeach
    </div>
</main>

<footer>
    © {{ date('Y') }} Yn Hijab Fashion
</footer>
</body>
</html>
