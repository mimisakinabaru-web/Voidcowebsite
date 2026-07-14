<?php
session_start();

// ==========================================
// GERBANG KEAMANAN: WAJIB LOGIN
// ==========================================
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Akses Eksklusif! Anda harus login terlebih dahulu untuk melihat katalog VOIDCO.'); window.location='login.php';</script>";
    exit;
}
// ==========================================

include 'koneksi.php';

// Menghitung jumlah keranjang (jika ada)
$jumlah_keranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $id => $jumlah) {
        $jumlah_keranjang += $jumlah;
    }
}

// Mengambil data produk
$query = "SELECT * FROM tabel_produk";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOIDCO - Official Webstore</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700;900&display=swap');

        :root {
            --bg-dark: #070314;
            --bg-glass: rgba(20, 10, 35, 0.7);
            --primary-neon: #B14AED;
            --accent-pink: #FF007A;
            --text-main: #F8F9FA;
            --text-dim: #9E8DB3;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(177, 74, 237, 0.08), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(255, 0, 122, 0.08), transparent 25%);
        }

        /* 1. RUNNING TEXT PROMO */
        .promo-bar {
            background: linear-gradient(90deg, var(--primary-neon), var(--accent-pink));
            color: #fff;
            padding: 8px 0;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            overflow: hidden;
            white-space: nowrap;
        }

        /* 2. NAVBAR PROFESIONAL */
        nav {
            background: var(--bg-glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(177, 74, 237, 0.2);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-logo {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 3px;
            background: linear-gradient(to right, #fff, var(--primary-neon));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 30px;
        }
        .nav-links a {
            color: var(--text-main);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .nav-links a:hover {
            color: var(--primary-neon);
        }
        .nav-icons a {
            color: var(--text-main);
            text-decoration: none;
            margin-left: 20px;
            font-weight: 700;
            font-size: 14px;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 20px;
            transition: 0.3s;
        }
        .nav-icons a:hover {
            border-color: var(--primary-neon);
            box-shadow: 0 0 10px rgba(177, 74, 237, 0.3);
        }

        /* 3. HERO BANNER */
        .hero {
            padding: 100px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            position: relative;
        }
        .hero h1 {
            font-size: 64px;
            font-weight: 900;
            margin: 0 0 20px 0;
            line-height: 1.1;
            text-transform: uppercase;
        }
        .hero h1 span {
            color: transparent;
            -webkit-text-stroke: 1px var(--primary-neon);
        }
        .hero p {
            font-size: 18px;
            color: var(--text-dim);
            max-width: 600px;
            margin: 0 auto 40px auto;
        }
        .btn-explore {
            display: inline-block;
            padding: 15px 40px;
            background: var(--text-main);
            color: var(--bg-dark);
            text-decoration: none;
            font-weight: 900;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s;
        }
        .btn-explore:hover {
            background: var(--primary-neon);
            color: white;
            box-shadow: 0 0 20px rgba(177, 74, 237, 0.5);
        }

        /* 4. SECTION PRODUK */
        .section-title {
            text-align: center;
            margin: 80px 0 40px 0;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 2px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
        }
        .grid-produk {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .card-produk {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 20px;
            text-align: left;
            position: relative;
            transition: 0.4s;
        }
        .card-produk:hover {
            transform: translateY(-10px);
            border-color: rgba(177, 74, 237, 0.4);
            background: rgba(255, 255, 255, 0.04);
        }
        .badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--accent-pink);
            color: white;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 900;
            border-radius: 20px;
            z-index: 2;
            letter-spacing: 1px;
            box-shadow: 0 0 10px rgba(255, 0, 122, 0.4);
        }
        .card-produk img {
            width: 100%;
            height: 280px;
            object-fit: contain;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
            transition: 0.4s;
        }
        .card-produk:hover img {
            transform: scale(1.03);
        }
        .kategori-teks {
            font-size: 12px;
            color: var(--primary-neon);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .nama-produk {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 10px 0;
            line-height: 1.3;
        }
        .harga-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        .harga-produk {
            font-size: 22px;
            font-weight: 900;
            color: #fff;
        }
        .btn-add {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--text-main);
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
            font-size: 12px;
            text-transform: uppercase;
        }
        .btn-add:hover {
            background: var(--text-main);
            color: var(--bg-dark);
        }

        /* 5. FOOTER MEWAH */
        footer {
            margin-top: 100px;
            background: #04010a;
            padding: 60px 40px 20px 40px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto 60px auto;
        }
        .footer-col h3 {
            font-size: 24px;
            margin: 0 0 20px 0;
        }
        .footer-col h4 {
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .footer-col ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-col ul li {
            margin-bottom: 12px;
        }
        .footer-col ul li a {
            color: var(--text-main);
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .footer-col ul li a:hover {
            color: var(--primary-neon);
        }
        .copyright {
            text-align: center;
            color: var(--text-dim);
            font-size: 13px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
    </style>
</head>
<body>

<div class="promo-bar">
    <marquee scrollamount="8">
        🔥 FREE SHIPPING FOR ORDERS OVER RP 500.000 &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp; 
        ⚡ NEW COLLECTION DROP EXCLUSIVE IN WEBSITE &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;
        💎 JOIN VIP MEMBER TO GET 20% OFF
    </marquee>
</div>

<nav>
    <a href="#" class="nav-logo">VOIDCO</a>
    <div class="nav-links">
        <a href="#">Toko</a>
        <a href="#">Koleksi Baru</a>
        <a href="#">Lookbook</a>
        <a href="#">Tentang</a>
    </div>
    <div class="nav-icons">
        <a href="logout.php" style="border-color: transparent; color: var(--accent-pink);">Hai, <?php echo $_SESSION['nama_lengkap']; ?> [Keluar]</a>
        
        <a href="keranjang.php" style="background: var(--text-main); color: var(--bg-dark);">
            🛒 Cart (<?php echo $jumlah_keranjang; ?>)
        </a>
    </div>
</nav>

<div class="hero">
    <h1>Redefine Your<br><span>Street Identity</span></h1>
    <p>Koleksi pakaian premium yang dirancang khusus untuk mendobrak batas gaya urban. Diproduksi secara eksklusif dengan material berkualitas tertinggi.</p>
    <a href="#katalog" class="btn-explore">Eksplorasi Katalog</a>
</div>

<div class="container" id="katalog">
    <h2 class="section-title">LATEST DROPS</h2>
    
    <div class="grid-produk">
        <?php 
        $counter = 1;
        while ($row = mysqli_fetch_assoc($result)) : 
            $badge_text = ($counter == 1) ? "NEW DROP" : (($counter == 2) ? "BEST SELLER" : "LIMITED");
        ?>
            <div class="card-produk">
                <div class="badge"><?php echo $badge_text; ?></div>
                <img src="assets/images/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama_produk']; ?>">
                
                <div class="kategori-teks">Voidco Originals</div>
                <div class="nama-produk"><?php echo $row['nama_produk']; ?></div>
                
                <div class="harga-wrapper">
                    <div class="harga-produk">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div>
                    <a href="keranjang.php?action=add&id=<?php echo $row['id_produk']; ?>" class="btn-add">Beli</a>
                </div>
            </div>
        <?php 
        $counter++;
        endwhile; 
        ?>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h3>VOIDCO</h3>
            <p style="color: var(--text-dim); font-size: 14px; line-height: 1.6; max-width: 250px;">
                Merek streetwear independen berbasis di Indonesia. Mendesain pakaian untuk kultur urban masa kini dan masa depan.
            </p>
        </div>
        <div class="footer-col">
            <h4>Bantuan</h4>
            <ul>
                <li><a href="#">Lacak Pesanan</a></li>
                <li><a href="#">Pengembalian Barang</a></li>
                <li><a href="#">Panduan Ukuran</a></li>
                <li><a href="#">FAQ / Tanya Jawab</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Perusahaan</h4>
            <ul>
                <li><a href="#">Tentang Voidco</a></li>
                <li><a href="#">Syarat & Ketentuan</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
                <li><a href="#">Karir</a></li>
            </ul>
        </div>
        