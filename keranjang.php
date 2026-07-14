<?php
session_start();

// ==========================================
// GERBANG KEAMANAN: WAJIB LOGIN
// ==========================================
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Akses ditolak! Anda harus login terlebih dahulu.'); window.location='login.php';</script>";
    exit;
}
// ==========================================

include 'koneksi.php';

// Logika Menambahkan Produk ke Keranjang
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id_produk = intval($_GET['id']);
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += 1;
    } else {
        $_SESSION['keranjang'][$id_produk] = 1;
    }
    header('Location: keranjang.php');
    exit;
}

// Logika Menghapus Produk dari Keranjang
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id_produk = intval($_GET['id']);
    unset($_SESSION['keranjang'][$id_produk]);
    header('Location: keranjang.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - VOIDCO</title>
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
            background-image: radial-gradient(circle at top right, rgba(177, 74, 237, 0.1), transparent 40%);
        }

        header {
            background: var(--bg-glass);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(177, 74, 237, 0.2);
            padding: 30px 20px;
            text-align: center;
        }

        header h2 {
            margin: 0;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 2px;
            background: linear-gradient(to right, #fff, var(--primary-neon));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table th, table td {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(177, 74, 237, 0.1);
        }

        table th {
            color: var(--primary-neon);
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            font-weight: 900;
        }

        .img-keranjang {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .btn-hapus {
            padding: 8px 16px;
            background: var(--accent-pink);
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            box-shadow: 0 0 15px var(--accent-pink);
        }

        .total-box {
            text-align: right;
            font-size: 24px;
            font-weight: 900;
            color: white;
            margin-bottom: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
        }
        
        .total-box span {
            color: var(--primary-neon);
        }

        .navigasi-tombol {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-kembali {
            padding: 15px 30px;
            color: var(--text-main);
            border: 1px solid rgba(255,255,255,0.2);
            text-decoration: none;
            border-radius: 30px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
            font-size: 13px;
        }

        .btn-kembali:hover {
            border-color: var(--primary-neon);
            color: var(--primary-neon);
        }

        .btn-checkout {
            padding: 15px 40px;
            background: linear-gradient(45deg, var(--primary-neon), var(--accent-pink));
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 900;
            text-transform: uppercase;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(255, 0, 122, 0.3);
            font-size: 13px;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(177, 74, 237, 0.5);
        }
    </style>
</head>
<body>

<header>
    <h2>Review Your Selection</h2>
</header>

<div class="container">
    <?php if (empty($_SESSION['keranjang'])) : ?>
        <h3 style="text-align:center; color: var(--text-dim); font-weight: 400;">Keranjang belanja Anda kosong.</h3>
        <div style="text-align:center; margin-top:30px;">
            <a href="index.php" class="btn-kembali">Kembali ke Katalog</a>
        </div>
    <?php else : ?>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Nama Pakaian</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_belanja = 0;
                foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) : 
                    $query = "SELECT * FROM tabel_produk WHERE id_produk = $id_produk";
                    $result = mysqli_query($koneksi, $query);
                    $produk = mysqli_fetch_assoc($result);
                    $subtotal = $produk['harga'] * $jumlah;
                    $total_belanja += $subtotal;
                ?>
                <tr>
                    <td><img src="assets/images/<?php echo $produk['gambar']; ?>" class="img-keranjang" alt="Foto"></td>
                    <td style="font-weight: 700; text-align: left;"><?php echo $produk['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                    <td style="font-weight: 900; font-size: 18px; color: var(--primary-neon);"><?php echo $jumlah; ?></td>
                    <td style="font-weight: 700;">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    <td>
                        <a href="keranjang.php?action=remove&id=<?php echo $id_produk; ?>" class="btn-hapus" onclick="return confirm('Keluarkan item dari keranjang?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">
            Total Tagihan: <span>Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
        </div>

        <div class="navigasi-tombol">
            <a href="index.php" class="btn-kembali">&larr; Lanjutkan Berbelanja</a>
            <a href="checkout.php" class="btn-checkout">Lanjut Pemesanan &rarr;</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
