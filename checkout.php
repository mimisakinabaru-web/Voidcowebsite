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

// Validasi jika keranjang kosong
if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang Anda kosong! Silakan pilih pakaian terlebih dahulu.'); window.location='index.php';</script>";
    exit;
}

// Menghitung total belanja dan menyusun daftar pesanan
$total_belanja = 0;
$daftar_pesanan_wa = "";

foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
    $query = "SELECT * FROM tabel_produk WHERE id_produk = $id_produk";
    $result = mysqli_query($koneksi, $query);
    $produk = mysqli_fetch_assoc($result);
    
    $subtotal = $produk['harga'] * $jumlah;
    $total_belanja += $subtotal;
    
    // Format teks daftar produk
    $daftar_pesanan_wa .= "- " . $produk['nama_produk'] . " (" . $jumlah . "x)\n";
}

// ==========================================
// LOGIKA MENYIMPAN PESANAN KE DATABASE 
// DAN PENGALIHAN KE WHATSAPP
// ==========================================
if (isset($_POST['buat_pesanan'])) {
    $nama = $_POST['nama_penerima'];
    $alamat = $_POST['alamat'];
    $detail = $daftar_pesanan_wa;
    $total = $total_belanja;

    // Simpan ke database
    $query_simpan = "INSERT INTO tabel_pesanan (nama_penerima, alamat, detail_pesanan, total_belanja) VALUES ('$nama', '$alamat', '$detail', '$total')";
    
    if (mysqli_query($koneksi, $query_simpan)) {
        // Kosongkan keranjang setelah berhasil disimpan
        unset($_SESSION['keranjang']);
        
        // Format teks URL untuk WhatsApp (menggunakan nomor 08977606090)
        $teks_wa = urlencode("Halo Admin Voidco, saya ingin mengonfirmasi pembayaran untuk pesanan berikut:\n\n" . $detail . "\nTotal Tagihan: Rp " . number_format($total, 0, ',', '.'));
        $url_wa = "https://wa.me/628977606090?text=" . $teks_wa;
        
        // Alihkan ke WA menggunakan JavaScript (Langsung di tab yang sama agar tidak diblokir browser)
        echo "<script>
                alert('Pesanan berhasil dicatat di sistem! Klik OK untuk melanjutkan ke WhatsApp.');
                window.location.href = '$url_wa';
              </script>";
        exit;
    } else {
        echo "<script>alert('Error Database: Pastikan tabel_pesanan sudah dibuat di phpMyAdmin!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - VOIDCO</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700;900&display=swap');
        :root { --bg-dark: #070314; --bg-glass: rgba(20, 10, 35, 0.7); --primary-neon: #B14AED; --accent-pink: #FF007A; --text-main: #F8F9FA; --text-dim: #9E8DB3; --dana-blue: #118EEA; }
        body { font-family: 'Space Grotesk', sans-serif; background-color: var(--bg-dark); color: var(--text-main); margin: 0; padding: 0; background-image: radial-gradient(circle at bottom left, rgba(255, 0, 122, 0.1), transparent 40%); }
        header { background: var(--bg-glass); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(177, 74, 237, 0.2); padding: 30px 20px; text-align: center; }
        header h2 { margin: 0; font-size: 32px; font-weight: 900; letter-spacing: 2px; background: linear-gradient(to right, #fff, var(--accent-pink)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-transform: uppercase; }
        .container { max-width: 750px; margin: 40px auto; padding: 30px; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 24px; }
        .invoice-box { background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(177, 74, 237, 0.2); padding: 25px; border-radius: 16px; margin-bottom: 30px; }
        .invoice-box h3 { margin-top: 0; color: var(--primary-neon); font-size: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
        .form-grup { margin-bottom: 25px; }
        .form-grup label { display: block; margin-bottom: 10px; color: var(--text-main); font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .form-grup input, .form-grup textarea { width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); color: white; border-radius: 12px; font-family: inherit; font-size: 15px; box-sizing: border-box; transition: 0.3s; }
        .form-grup input:focus, .form-grup textarea:focus { outline: none; border-color: var(--primary-neon); box-shadow: 0 0 15px rgba(177, 74, 237, 0.4); }
        .payment-info { background: rgba(177, 74, 237, 0.05); border: 1px dashed var(--primary-neon); padding: 25px; border-radius: 16px; margin-bottom: 30px; }
        .opsi-bayar { background: rgba(0, 0, 0, 0.5); border: 1px solid rgba(255, 255, 255, 0.1); padding: 20px; border-radius: 12px; margin-top: 15px; text-align: center; }
        .rekening-title { font-size: 14px; color: var(--text-main); font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .rekening-number, .dana-number { font-size: 24px; font-weight: 900; letter-spacing: 2px; margin: 10px 0; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .rekening-number { background-image: linear-gradient(to right, var(--primary-neon), var(--accent-pink)); }
        .dana-number { background-image: linear-gradient(to right, var(--dana-blue), #41A4EE); }
        .btn-wa { display: block; width: 100%; padding: 18px; background: #075E54; color: white; text-align: center; border-radius: 30px; font-size: 15px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; border: none; cursor: pointer; font-family: inherit; }
        .btn-wa:hover { background: #128C7E; box-shadow: 0 0 20px rgba(37, 211, 102, 0.4); transform: translateY(-2px); }
        .kembali { display: block; text-align: center; margin-top: 25px; color: var(--text-dim); text-decoration: none; font-weight: 700; font-size: 14px; }
    </style>
</head>
<body>

<header>
    <h2>Complete Order</h2>
</header>

<div class="container">
    <div class="invoice-box">
        <h3>Ringkasan Pembelian</h3>
        <ul style="list-style-type: none; padding: 0; margin: 0; font-size: 16px; line-height: 2;">
            <?php echo str_replace("\n", "<br>", $daftar_pesanan_wa); ?>
        </ul>
        <h2 style="text-align: right; margin: 20px 0 0 0; font-weight: 900; font-size: 28px;">
            Total: <span style="color:var(--accent-pink);">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
        </h2>
    </div>

    <form action="" method="POST">
        <div class="form-grup">
            <label>Nama Lengkap Penerima</label>
            <input type="text" name="nama_penerima" required autocomplete="off">
        </div>
        
        <div class="form-grup">
            <label>Alamat Pengiriman Lengkap</label>
            <textarea name="alamat" required rows="4"></textarea>
        </div>

        <div class="payment-info">
            <p style="margin: 0; font-size: 15px; color: var(--text-main); font-weight: 700; text-align: center;">Pilih metode pembayaran resmi VOIDCO:</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="opsi-bayar">
                    <div class="rekening-title">Transfer Bank (BRI)</div>
                    <div class="rekening-number">0123-45-678910-50-1</div>
                    <p style="margin: 0; font-size: 13px; color: var(--text-dim);">a.n. Mimi Sakina</p>
                </div>
                <div class="opsi-bayar">
                    <div class="rekening-title" style="color: var(--dana-blue);">E-Wallet (DANA)</div>
                    <div class="dana-number">0897-7606-090</div>
                    <p style="margin: 0; font-size: 13px; color: var(--text-dim);">a.n. Mimi Sakina</p>
                </div>
            </div>
        </div>
        
        <button type="submit" name="buat_pesanan" class="btn-wa">Konfirmasi & Kirim Bukti Transfer via WhatsApp</button>
    </form>
    
    <a href="keranjang.php" class="kembali">&larr; Kembali ke Keranjang Belanja</a>
</div>

</body>
</html>
