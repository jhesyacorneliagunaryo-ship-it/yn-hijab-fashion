<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffdada">
    <title>Pengaturan Tampilan — Yn Hijab Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{--canvas:#fff0ee;--surface:#ffe7e5;--pink:#ff9d9d;--ink:#26191b;--muted:#735c5e;--line:#f0b5b5}
        *{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font:15px 'DM Sans',Arial,sans-serif}
        header{padding:18px 5%;display:flex;justify-content:space-between;align-items:center;gap:15px;background:#ffdada;border-bottom:1px solid var(--line)}
        header a{color:inherit;text-decoration:none;font-weight:700}main{max-width:980px;margin:34px auto;padding:0 18px 50px}
        h1,h2{font-family:'Playfair Display',Georgia,serif}h1{margin:0 0 8px;font-size:38px}h2{margin:0 0 7px;font-size:23px}
        .intro,.help{color:var(--muted);line-height:1.65}.panel{margin-top:20px;padding:24px;background:var(--surface);border:1px solid var(--line);border-radius:18px}
        .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.field{display:grid;gap:7px}.field.full{grid-column:1/-1}
        label{font-weight:700}input:not([type=checkbox]):not([type=color]),textarea{width:100%;padding:12px;border:1px solid #ffbdbd;border-radius:10px;font:inherit;background:white}
        textarea{min-height:110px;resize:vertical}.help{margin:0;font-size:12px}.colors{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
        .color-field{display:flex;align-items:center;gap:10px;padding:10px;border:1px solid var(--line);border-radius:12px}.color-field input{width:42px;height:38px;border:0;padding:0;background:none;cursor:pointer}
        .image-row{display:grid;grid-template-columns:130px 1fr;align-items:center;gap:16px}.preview{width:130px;height:95px;object-fit:cover;border-radius:12px;background:#ffe9e7}
        .toggles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.toggle{display:flex;align-items:center;gap:10px;padding:13px;border:1px solid var(--line);border-radius:12px;background:#ffe9e7}.toggle input{width:18px;height:18px;accent-color:#ff9d9d}
        .actions{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:24px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:43px;padding:0 18px;border:0;border-radius:24px;background:var(--pink);color:var(--ink);font-weight:700;text-decoration:none;cursor:pointer}.btn.secondary{background:#ffe9e7}
        .success{padding:13px 16px;background:#e6f4e9;border-radius:11px}.errors{padding:12px 16px;color:#922d39;background:#fff0f0;border-radius:11px}
        @media(max-width:650px){header{align-items:flex-start;flex-direction:column}.grid,.colors,.toggles{grid-template-columns:1fr}.image-row{grid-template-columns:95px 1fr}.preview{width:95px;height:78px}.actions{align-items:stretch;flex-direction:column}h1{font-size:32px}}
            .home-button{display:inline-flex;align-items:center;gap:18px;background:#ff9d9d;padding:13px 20px;border-radius:30px;font:600 13px 'DM Sans',sans-serif;color:#26191b;text-decoration:none;transition:transform .2s,background .2s}.home-button:hover{transform:translateY(-2px);background:#e98790}
</style>
</head>
<body>
<header>
    <a class="home-button" href="{{ route('admin.dashboard') }}">Kembali</a>
    <strong>Yn Hijab Fashion · Pengaturan Tampilan</strong>
</header>
<main>
    <h1>Atur tampilan website</h1>
    <p class="intro">Ubah nama brand, tulisan dan foto banner, warna, serta bagian beranda langsung dari sini. Kamu tidak perlu mengedit kode.</p>

    @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="errors"><strong>Ada yang perlu diperbaiki:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <section class="panel">
            <h2>Identitas brand</h2>
            <p class="help">Nama dan tagline yang tampil di bagian atas beranda.</p>
            <div class="grid">
                <div class="field"><label for="brand_name">Nama brand</label><input id="brand_name" name="brand_name" value="{{ old('brand_name', $settings['brand_name']) }}" required maxlength="100"></div>
                <div class="field"><label for="brand_tagline">Tagline</label><input id="brand_tagline" name="brand_tagline" value="{{ old('brand_tagline', $settings['brand_tagline']) }}" maxlength="150"></div>
                <div class="field full"><label>Logo</label><div class="image-row"><img class="preview" src="{{ str_starts_with($settings['brand_logo'], 'images/') ? asset($settings['brand_logo']) : asset('storage/'.$settings['brand_logo']) }}" alt="Logo saat ini"><div><input type="file" name="brand_logo" accept="image/jpeg,image/png,image/webp"><p class="help">JPG, PNG, atau WEBP maksimal 4 MB. Kosongkan jika tidak ingin mengganti.</p></div></div></div>
            </div>
        </section>

        <section class="panel">
            <h2>Banner utama</h2>
            <p class="help">Tekan Enter di judul untuk membuat baris baru.</p>
            <div class="grid">
                <div class="field"><label for="hero_eyebrow">Tulisan kecil di atas judul</label><input id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings['hero_eyebrow']) }}" maxlength="100"></div>
                <div class="field"><label for="hero_title">Judul banner</label><textarea id="hero_title" name="hero_title" required maxlength="255">{{ old('hero_title', $settings['hero_title']) }}</textarea></div>
                <div class="field full"><label for="hero_description">Deskripsi banner</label><textarea id="hero_description" name="hero_description" maxlength="1200">{{ old('hero_description', $settings['hero_description']) }}</textarea></div>
                <div class="field full"><label>Foto banner (opsional)</label><div class="image-row"><img class="preview" src="{{ $settings['hero_image'] ? (str_starts_with($settings['hero_image'], 'images/') ? asset($settings['hero_image']) : asset('storage/'.$settings['hero_image'])) : asset('images/yn/yn14.jpeg') }}" alt="Foto banner saat ini"><div><input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp"><p class="help">JPG, PNG, atau WEBP maksimal 4 MB. Banner saat ini tanpa foto; foto akan tampil di samping teks jika kamu memilihnya.</p></div></div></div>
            </div>
        </section>

        <section class="panel">
            <h2>Warna website</h2>
            <p class="help">Pilih warna dari kotak warna. Perubahan diterapkan ke beranda.</p>
            <div class="colors">
                @foreach(['color_bg'=>'Latar utama','color_section'=>'Latar bagian','color_accent'=>'Warna aksen','color_text'=>'Warna tulisan'] as $key=>$label)
                    <label class="color-field" for="{{ $key }}"><input id="{{ $key }}" type="color" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}"><span>{{ $label }}</span></label>
                @endforeach
            </div>
        </section>

        <section class="panel">
            <h2>Bagian di beranda</h2>
            <p class="help">Hilangkan tanda centang untuk menyembunyikan bagian. Isi dan foto bagian lain tetap dapat diatur lewat menu Konten Halaman.</p>
            <div class="toggles">
                @foreach(['show_collection'=>'Koleksi produk','show_why_us'=>'Mengapa memilih kami','show_about'=>'Tentang kami','show_lookbook'=>'Lookbook','show_gallery'=>'Galeri','show_owner'=>'Profil owner','show_contact'=>'Ajakan kontak'] as $key=>$label)
                    <label class="toggle"><input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $settings[$key]) === '1')><span>{{ $label }}</span></label>
                @endforeach
            </div>
        </section>

        <div class="actions"><a class="btn secondary" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website</a><button class="btn" type="submit">Simpan Perubahan</button></div>
    </form>
</main>
</body>
</html>
