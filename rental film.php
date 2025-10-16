<?php
$movies = [
    [
        'title' => 'The Silent hour',
        'year' => '2024',
        'genre' => 'Drama',
        'price' => '3.99',
        'poster' => 'images/silent.jpg'
    ],
    [
        'title' => 'Reborn',
        'year' => '2016',
        'genre' => 'Action',
        'price' => '3.55',
        'poster' => 'images/reborn.jpg'
    ],
    [
        'title' => 'Neon Streets',
        'year' => '2023',
        'genre' => 'Sci-fi',
        'price' => '4.99',
        'poster' => 'https://picsum.photos/seed/2/400/600'
    ],
    [
        'title' => 'Island Escape',
        'year' => '2022',
        'genre' => 'Adventure',
        'price' => '2.99',
        'poster' => 'https://picsum.photos/seed/3/400/600'
    ],
    [
        'title' => 'Midnight Caller',
        'year' => '2021',
        'genre' => 'Thriller',
        'price' => '3.49',
        'poster' => 'https://picsum.photos/seed/4/400/600'
    ],
    [
        'title' => 'Sunset Boulevard',
        'year' => '2020',
        'genre' => 'Romance',
        'price' => '2.49',
        'poster' => 'https://picsum.photos/200'
    ],
    [
        'title' => 'Laskar Pelangi',
        'year' => '2008',
        'genre' => 'Drama',
        'price' => '2.99',
        'poster' => 'images/Laskar.jpg'
    ],
];

// Simple search/filter handling
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$genreFilter = isset($_GET['genre']) ? trim($_GET['genre']) : '';

$filtered = array_filter($movies, function($m) use ($search, $genreFilter) {
    if ($search !== '' && stripos($m['title'], $search) === false) return false;
    if ($genreFilter !== '' && strtolower($m['genre']) !== strtolower($genreFilter)) return false;
    return true;
});

$genres = array_values(array_unique(array_map(function($m){return $m['genre'];}, $movies)));
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rent Movie — Sewa Film Favorit</title>
    <style>
        :root{--accent:#6C63FF;--muted:#6b7280;--bg:#0f172a}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,system-ui,Segoe UI,Roboto,'Helvetica Neue',Arial;background:#0b1020;color:#e6eef8}
        .container{max-width:1100px;margin:32px auto;padding:0 20px}
    
        header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:52px;height:52px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#ff8a65);display:flex;align-items:center;justify-content:center;font-weight:700;color:white}
        nav a{color:inherit;text-decoration:none;margin-left:18px;font-weight:600;opacity:.9}
        
        .hero{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:center;background:linear-gradient(180deg,rgba(108,99,255,0.06),transparent);padding:24px;border-radius:14px}
        .hero h1{margin:0;font-size:28px;line-height:1.05}
        .hero p{color:var(--muted);margin-top:8px}
        .search-bar{display:flex;margin-top:16px}
        .search-bar input{flex:1;padding:12px 14px;border-radius:10px 0 0 10px;border:1px solid rgba(255,255,255,0.06);background:transparent;color:inherit}
        .search-bar button{padding:12px 16px;border-radius:0 10px 10px 0;border:0;background:var(--accent);color:white;font-weight:700;cursor:pointer}
        .card-cta{background:#06102a;padding:12px;border-radius:12px;text-align:center}
        .movie-poster{width:100%;border-radius:8px;box-shadow:0 8px 30px rgba(2,6,23,0.6)}
        
        .controls{display:flex;justify-content:space-between;align-items:center;margin:22px 0}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:18px}
        .movie{background:linear-gradient(180deg,#07112a,rgba(255,255,255,0.02));padding:12px;border-radius:12px}
        .movie img{width:100%;height:300px;object-fit:cover;border-radius:8px}
        .meta{display:flex;justify-content:space-between;align-items:center;margin-top:10px}
        .title{font-weight:700}
        .genre{font-size:12px;color:var(--muted)}
        .price{background:rgba(255,255,255,0.03);padding:6px 10px;border-radius:8px}
        .btn{display:inline-block;padding:8px 12px;border-radius:8px;background:var(--accent);color:white;text-decoration:none;font-weight:700}
        
        footer{margin-top:28px;padding:24px 0;color:var(--muted);text-align:center}
        
        @media (max-width:900px){
            .hero{grid-template-columns:1fr}
            .movie img{height:250px}
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="brand">
            <div class="logo">RM</div>
            <div>
                <div style="font-weight:800;letter-spacing:0.2px">Rent Movie</div>
                <div style="font-size:12px;color:var(--muted);margin-top:3px">Sewa film. Tonton kapan saja.</div>
            </div>
        </div>
        <nav>
            <a href="#">Home</a>
            <a href="#">Katalog</a>
            <a href="#">Kontak</a>
            <a href="#" style="margin-left:18px" class="btn">Masuk</a>
        </nav>
    </header>

    <section class="hero">
        <div>
            <h1>Temukan film yang ingin kamu tonton hari ini</h1>
            <p>Jelajahi koleksi film kami — dari drama berat hingga petualangan penuh aksi. Sewa mudah, tonton langsung.</p>

            <form class="search-bar" method="get">
                <input type="search" name="q" placeholder="Cari judul film..." value="<?=htmlspecialchars($search)?>">
                <button type="submit">Cari</button>
            </form>

            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap">
                <form method="get" style="display:inline">
                    <select name="genre" onchange="this.form.submit()" style="padding:8px;border-radius:10px;background:transparent;border:1px solid rgba(255,255,255,0.05);color:inherit">
                        <option value="">Semua Genre</option>
                        <?php foreach($genres as $g): ?>
                            <option value="<?=htmlspecialchars($g)?>" <?=($g===$genreFilter)?'selected':''?>><?=htmlspecialchars($g)?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <a href="?" style="padding:8px 12px;border-radius:10px;background:rgba(255,255,255,0.03);text-decoration:none;color:var(--muted)">Reset</a>
            </div>

            <div class="controls">
                <div style="color:var(--muted)">Menampilkan <strong><?=count($filtered)?></strong> film</div>
                <div style="color:var(--muted);font-size:13px">Urutkan: <select onchange="location.search='sort='+this.value" style="background:transparent;border:0;color:inherit">
                    <option value="new">Terbaru</option>
                    <option value="price_low">Harga naik</option>
                </select></div>
            </div>
        </div>
        <aside class="card-cta">
            <img src="silent - Copy.jpg" alt="hero" class="movie-poster">
            <div style="margin-top:12px;text-align:left">
                <div style="font-weight:800">Rekomendasi Hari Ini</div>
                <div style="color:var(--muted);margin-top:6px">Dapatkan diskon sewa film pertama Anda.</div>
                <div style="margin-top:10px"><a class="btn" href="#">Sewa Sekarang</a></div>
            </div>
        </aside>
    </section>

    <main style="margin-top:22px">
        <div class="grid">
            <?php foreach($filtered as $m): ?>
                <article class="movie">
                    <img src="<?=htmlspecialchars($m['poster'])?>" alt="<?=htmlspecialchars($m['title'])?>">
                    <div style="margin-top:8px">
                        <div class="meta">
                            <div>
                                <div class="title"><?=htmlspecialchars($m['title'])?></div>
                                <div class="genre"><?=htmlspecialchars($m['genre'])?> • <?=$m['year']?></div>
                            </div>
                            <div style="text-align:right">
                                <div class="price">$<?=htmlspecialchars($m['price'])?></div>
                                <div style="margin-top:8px"><a href="#" class="btn">Sewa</a></div>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if(empty($filtered)): ?>
            <div style="text-align:center;padding:40px;color:var(--muted)">Tidak ada film yang cocok dengan pencarian Anda.</div>
        <?php endif; ?>
    </main>

    <footer>
        &copy; <?=date('Y')?> Rent Movie. All rights reserved.
    </footer>
</div>
</body>
</html>
