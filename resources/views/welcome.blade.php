<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Yayasan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        /* NAVBAR */
        .navbar {
            background: #0f5132;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
        }

        .btn-gold {
            background: #d4a017;
            padding: 8px 14px;
            border-radius: 6px;
        }

        /* HERO */
        .hero {
            background: linear-gradient(rgba(15,81,50,0.85), rgba(15,81,50,0.85)),
                        url('https://images.unsplash.com/photo-1607746882042-944635dfe10e');
            background-size: cover;
            padding: 100px 40px;
            color: white;
        }

        .hero h1 {
            font-size: 42px;
            max-width: 500px;
        }

        .hero p {
            margin: 15px 0;
        }

        .btn {
            display: inline-block;
            background: #0f5132;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 10px;
        }

        .btn-gold2 {
            background: #d4a017;
            color: black;
        }

        /* STATS */
        .stats {
            display: flex;
            justify-content: center;
            gap: 50px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 900px;
            margin: -40px auto 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stats div {
            text-align: center;
        }

        /* SECTION */
        section {
            padding: 60px 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        /* TENTANG */
        .tentang-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .tentang-img img {
            width: 100%;
            border-radius: 10px;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card .content {
            padding: 15px;
        }

        /* PROGRAM */
        .program {
            background: #0f5132;
            color: white;
        }

        /* DONASI */
        .donasi-box {
            background: #0f5132;
            color: white;
            padding: 20px;
            border-radius: 12px;
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .nominal button {
            margin: 5px;
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
        }

        /* GALERI */
        .galeri img {
            width: 100%;
            border-radius: 10px;
        }

    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div><b>Yayasan</b></div>
    <div>
        <a href="#">Home</a>
        <a href="#">Tentang</a>
        <a href="#">Program</a>
        <a href="#">Donasi</a>
        <a href="#">Berita</a>
        <a href="#">Galeri</a>
        <a href="#">Kontak</a>
        <a href="#" class="btn-gold">Donasi Sekarang</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Bersama Kita Membantu Sesama</h1>
    <p>Menyalurkan bantuan dengan amanah & transparan</p>

    <a href="#" class="btn btn-gold2">Donasi Sekarang</a>
    <a href="#" class="btn">Lihat Program</a>
</div>

<!-- STATS -->
<div class="stats">
    <div>
        <h3>1200+</h3>
        <p>Donatur</p>
    </div>
    <div>
        <h3>50+</h3>
        <p>Program</p>
    </div>
    <div>
        <h3>10.000+</h3>
        <p>Penerima</p>
    </div>
</div>

<!-- TENTANG -->
<section>
    <h2>Tentang Kami</h2>

    <div class="tentang-box">
        <div class="tentang-img">
            <img src="https://images.unsplash.com/photo-1593113630400-ea4288922497">
        </div>

        <div>
            <p>Kami adalah yayasan yang membantu sesama dengan amanah.</p>
            <p><b>Visi:</b> Masyarakat sejahtera</p>
            <p><b>Misi:</b> Amanah & transparan</p>
            <br>
            <a href="#" class="btn">Selengkapnya</a>
        </div>
    </div>
</section>

<!-- PROGRAM -->
<section class="program">
    <h2>Program Kami</h2>

    <div class="grid">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1603570419984-7f1b0c6d4a0c">
            <div class="content">
                <h3>Bantuan Pendidikan</h3>
                <a href="#" class="btn btn-gold2">Donasi</a>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1588072432836-e10032774350">
            <div class="content">
                <h3>Bantuan Kesehatan</h3>
                <a href="#" class="btn btn-gold2">Donasi</a>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754">
            <div class="content">
                <h3>Santunan Yatim</h3>
                <a href="#" class="btn btn-gold2">Donasi</a>
            </div>
        </div>
    </div>
</section>

<!-- DONASI -->
<section>
    <h2>Donasi Sekarang</h2>

    <div class="donasi-box">
        <p>Pilih Nominal:</p>

        <div class="nominal">
            <button>50K</button>
            <button>100K</button>
            <button>200K</button>
            <button>500K</button>
        </div>

        <br>
        <button class="btn btn-gold2">Donasi Sekarang</button>
    </div>
</section>

<!-- BERITA -->
<section>
    <h2>Berita Terbaru</h2>

    <div class="grid">
        @forelse($beritas ?? [] as $item)
        <div class="card">
            <img src="{{ asset('storage/' . $item->image) }}">
            <div class="content">
                <h3>{{ $item->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 80) }}</p>
                <a href="/berita/{{ $item->slug }}" class="btn">Baca</a>
            </div>
        </div>
        @empty
        <p style="text-align:center;">Belum ada berita</p>
        @endforelse
    </div>
</section>

<!-- GALERI -->
<section>
    <h2>Galeri Kegiatan</h2>

    <div class="grid galeri">
        <img src="https://images.unsplash.com/photo-1529390079861-591de354faf5">
        <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d">
        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac">
    </div>
</section>

</body>
</html>