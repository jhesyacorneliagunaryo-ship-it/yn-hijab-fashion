<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffd9d9">
    <meta name="description" content="YN Hijab Fashion menghadirkan hijab premium yang elegan dan nyaman untuk setiap hari.">
    <title>YN Hijab Fashion — Elegance in Every Thread</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-nav.css') }}">
    <style>
        :root{--editor-bg:{{ $settings['color_bg'] }};--editor-section:{{ $settings['color_section'] }};--editor-accent:{{ $settings['color_accent'] }};--editor-text:{{ $settings['color_text'] }}}
        body{background:var(--editor-bg);color:var(--editor-text)}
        .site-header,.hero,.difference{background-color:var(--editor-bg)}
        .collection,.feature-card,.about-section{background-color:var(--editor-section)}
        .site-footer,.button,.best-seller-badge,.nav-links a.active{background-color:var(--editor-accent)}
        .hero h1,.section-heading h2,.about-copy h2,.owner-copy h2{color:var(--editor-text)}
        .hero-actions{display:flex;align-items:center;gap:22px;margin-top:20px}
        .hero-with-image{display:grid;grid-template-columns:.9fr 1.1fr;align-items:center;gap:28px;min-height:390px}
        .hero-with-image .hero-art{display:block;height:300px}
        @media(max-width:680px){.hero-with-image{display:grid;grid-template-columns:1fr;gap:10px}.hero-with-image .hero-art{display:block;height:230px}.hero-actions{flex-wrap:wrap}}
    </style>
</head>
<body>
<header class="site-header" id="home">
    <a class="brand" href="{{ route('admin.login.form') }}" aria-label="Masuk Admin {{ $settings['brand_name'] }}" title="Login Admin">
        <img src="{{ str_starts_with($settings['brand_logo'], 'images/') ? asset($settings['brand_logo']) : asset('storage/'.$settings['brand_logo']) }}" alt="">
        <span><strong>{{ $settings['brand_name'] }}</strong><small>{{ $settings['brand_tagline'] }}</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="nav-links" aria-label="Navigasi utama">
        <a class="active" href="{{ url('/') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('collection') }}">Collection</a>
        <a href="{{ route('why-us') }}">Why Us</a>
        <a href="{{ route('contact') }}">Contact</a>
        <a href="{{ route('owner') }}">Owner</a>
    </nav>
</header>

<main>
    <section class="hero {{ $settings['hero_image'] ? 'hero-with-image' : '' }}">
        <div class="hero-copy">
            <p class="eyebrow">{{ $settings['hero_eyebrow'] }}</p>
            <h1>{!! nl2br(e($settings['hero_title'])) !!}</h1>
            <p class="hero-description">{{ $settings['hero_description'] }}</p>
            <div class="hero-actions"><a class="text-link" href="{{ route('about') }}">Our Story</a><a class="button" href="{{ route('collection') }}">Explore Collection <span aria-hidden="true">→</span></a></div>
        </div>
        <div class="hero-art" aria-label="Inspirasi gaya YN Hijab Fashion">
            <div class="hero-orbit"></div>
            <img class="hero-main-photo" src="{{ $settings['hero_image'] && str_starts_with($settings['hero_image'], 'images/') ? asset($settings['hero_image']) : ($settings['hero_image'] ? asset('storage/'.$settings['hero_image']) : asset('images/yn/yn14.jpeg')) }}" alt="Inspirasi koleksi {{ $settings['brand_name'] }}">
            <img class="hero-small-photo" src="{{ asset('images/yn/yn15.jpeg') }}" alt="Detail gaya YN Hijab Fashion">
            <div class="hero-note">MADE FOR<br>YOUR EVERYDAY</div>
            <span class="hero-flower" aria-hidden="true">✳</span>
        </div>
    </section>

    @if(($settings['show_collection'] ?? '1') === '1')
    <section class="section collection" id="collection">
        <div class="section-heading">
            <p class="eyebrow">Our Collection</p>
            <h2>Featured Products</h2>
            <p>Koleksi hijab pilihan dengan kualitas terbaik</p>
        </div>
        @php
            $featured = $products->sortByDesc(fn ($item) => (int) $item->best_seller)->take(3);
            $defaults = [
                ['name' => 'Voal Premium', 'price' => 55000, 'image' => 'yn1.jpeg'],
                ['name' => 'Bella Square', 'price' => 45000, 'image' => 'yn2.jpeg'],
                ['name' => 'Pashmina Ceruty', 'price' => 65000, 'image' => 'yn3.jpeg'],
            ];
        @endphp
        <div class="product-grid">
            @if($featured->isNotEmpty())
                @foreach($featured as $index => $product)
                    @php $fallback = $defaults[$index] ?? $defaults[0]; @endphp
                    <article class="product-card">
                        <a class="product-image" href="{{ route('collection') }}">
                            <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/yn/'.$fallback['image']) }}" alt="{{ $product->name }}">
                            @if($product->best_seller)<span class="best-seller-badge">Best Seller</span>@endif
                            <span class="image-shade"></span><span class="product-view">Lihat produk ↗</span>
                        </a>
                        <div class="product-info">
                            <div><h3>{{ $product->name }}</h3><p>Rp {{ number_format($product->price, 0, ',', '.') }}</p></div>
                        </div>
                    </article>
                @endforeach
            @else
                @foreach($defaults as $product)
                    <article class="product-card">
                        <a class="product-image" href="{{ route('collection') }}">
                            <img src="{{ asset('images/yn/'.$product['image']) }}" alt="{{ $product['name'] }}">
                            <span class="image-shade"></span><span class="product-view">Lihat produk ↗</span>
                        </a>
                        <div class="product-info">
                            <div><h3>{{ $product['name'] }}</h3><p>Rp {{ number_format($product['price'], 0, ',', '.') }}</p></div>
                        </div>
                    </article>
                @endforeach
            @endif
        </div>
        <style>
            .best-seller-badge{position:absolute;top:12px;left:12px;z-index:2;padding:7px 12px;border-radius:20px;background:#ee9299;color:#26191b;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
        </style>
    </section>
    @endif

    @if(($settings['show_why_us'] ?? '1') === '1')
    <section class="section difference" id="why-us">
        <div class="section-heading">
            <p class="eyebrow">Why Choose Us</p>
            <h2>Experience The Difference</h2>
        </div>
        @php
            $features = [
                ['title' => 'Premium Quality', 'text' => 'Menggunakan bahan pilihan yang nyaman dipakai.', 'image' => 'yn4.jpeg'],
                ['title' => 'Elegant Design', 'text' => 'Desain modern dan elegan untuk setiap kesempatan.', 'image' => 'yn5.jpeg'],
                ['title' => 'Friendly Service', 'text' => 'Kami siap membantu dengan pelayanan yang ramah.', 'image' => 'yn6.jpeg'],
                ['title' => 'Made with Love', 'text' => 'Setiap detail dipilih dengan penuh perhatian.', 'image' => 'yn7.jpeg'],
            ];
        @endphp
        <div class="feature-grid">
            @foreach($features as $feature)
                <article class="feature-card">
                    <img src="{{ asset('images/yn/'.$feature['image']) }}" alt="">
                    <div class="feature-copy"><h3>{{ $feature['title'] }}</h3><p>{{ $feature['text'] }}</p></div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    @if(($settings['show_about'] ?? '1') === '1')
    <section class="section about-section" id="about">
        <div class="about-photo"><img src="{{ !empty($contents['profile']->image) ? (str_starts_with($contents['profile']->image, 'images/') ? asset($contents['profile']->image) : asset('storage/'.$contents['profile']->image)) : asset('images/yn/yn16.jpeg') }}" alt="Cerita di balik YN Hijab Fashion"></div>
        <div class="about-copy">
            <p class="eyebrow">About Us</p>
            <h2>{{ $contents['profile']->title ?? 'Crafting Confidence, One Thread at a Time' }}</h2>
            <p>{{ $contents['profile']->body ?? 'Setiap perempuan punya cara istimewa untuk bersinar. Kami menghadirkan hijab yang menyatukan kenyamanan, kualitas, dan keanggunan agar kamu selalu percaya diri dalam setiap langkah.' }}</p>
        </div>
    </section>
    @endif

    @if(($settings['show_lookbook'] ?? '1') === '1')
    <section class="section lookbook-section" id="lookbook">
        <div class="lookbook-copy">
            <p class="eyebrow">Style Journal</p>
            <h2>Wear Your<br>Kind of Grace</h2>
            <p>Inspirasi sederhana untuk menemani hari-hari yang berarti.</p>
        </div>
        <div class="lookbook-photos">
            <img src="{{ asset('images/yn/yn17.jpeg') }}" alt="Inspirasi lookbook YN">
            <img src="{{ asset('images/yn/yn18.jpeg') }}" alt="Gaya hijab untuk keseharian">
        </div>
    </section>
    @endif

    @if(($settings['show_gallery'] ?? '1') === '1')
    <section class="section gallery-section" id="gallery">
        <div class="section-heading">
            <p class="eyebrow">A Little Inspiration</p><h2>Moments in YN</h2><p>Gaya dan cerita dari keseharian kami.</p>
        </div>
        <div class="gallery-grid">
            @foreach(['yn8.jpeg','yn9.jpeg','yn10.jpeg','yn11.jpeg','yn12.jpeg','yn13.jpeg'] as $photo)
                <a href="{{ route('collection') }}"><img src="{{ asset('images/yn/'.$photo) }}" alt="Inspirasi YN Hijab Fashion"></a>
            @endforeach
        </div>
    </section>
    @endif

    @if(($settings['show_owner'] ?? '1') === '1')
    <section class="section owner-section" id="owner">
        @php($owner = $contents['owner'] ?? null)
        <div class="owner-photo"><img src="{{ $owner && $owner->image ? (str_starts_with($owner->image, 'images/') ? asset($owner->image) : asset('storage/'.$owner->image)) : asset('images/yn/yn19.jpeg') }}" alt="{{ $owner->title ?? 'Pemilik YN Hijab Fashion' }}"></div>
        <div class="owner-copy">
            <p class="eyebrow">Meet The Owner</p>
            <h2>{{ $owner->title ?? 'A Brand with a Personal Touch' }}</h2>
            <p>{{ $owner->body ?? 'YN Hijab Fashion berawal dari kecintaan pada gaya yang anggun dan nyaman. Terima kasih sudah menjadi bagian dari perjalanan kecil kami.' }}</p>
        </div>
    </section>
    @endif

    @if(($settings['show_contact'] ?? '1') === '1')
    <section class="contact-section" id="contact">
        @php($contactIntro = $contents['contact_intro'] ?? null)
        <p class="eyebrow">{{ $contactIntro->subtitle ?? 'Let\'s Connect' }}</p><h2>{{ $contactIntro->title ?? 'Temukan gaya nyamanmu.' }}</h2>
        <p>{{ $contactIntro->body ?? 'Punya pertanyaan atau ingin memesan? Kami senang mendengar darimu.' }}</p>
    </section>
    @endif
</main>

<footer class="site-footer">
    <p>© {{ date('Y') }} {{ $settings['brand_name'] }}. Made with care.</p>
</footer>
<script src="{{ asset('js/profile.js') }}"></script>
</body>
</html>
