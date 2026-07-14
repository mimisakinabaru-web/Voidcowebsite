<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// LOGIKA LOGOUT ADMIN
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    unset($_SESSION['admin_logged_in']);
    echo "<script>alert('Sesi Admin diakhiri.'); window.location='admin.php';</script>";
    exit;
}

// LOGIKA LOGIN ADMIN
if (isset($_POST['login_admin'])) {
    if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        echo "<script>alert('Kredensial Admin Tidak Valid!'); window.location='admin.php';</script>";
    }
}

// LOGIKA TAMBAH PRODUK
if (isset($_POST['tambah_produk']) && isset($_SESSION['admin_logged_in'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    if (move_uploaded_file($tmp_name, "assets/images/" . $nama_file)) {
        mysqli_query($koneksi, "INSERT INTO tabel_produk (nama_produk, harga, gambar) VALUES ('$nama', '$harga', '$nama_file')");
        echo "<script>alert('Produk baru berhasil ditambahkan!'); window.location='admin.php';</script>";
    }
}

// LOGIKA HAPUS PRODUK
if (isset($_GET['action']) && $_GET['action'] == 'delete_produk' && isset($_SESSION['admin_logged_in'])) {
    $id = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM tabel_produk WHERE id_produk = $id");
    echo "<script>alert('Produk berhasil ditarik!'); window.location='admin.php';</script>";
    exit;
}

// LOGIKA UBAH STATUS PESANAN
if (isset($_POST['update_status']) && isset($_SESSION['admin_logged_in'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $status_baru = $_POST['status_pesanan'];
    mysqli_query($koneksi, "UPDATE tabel_pesanan SET status_pesanan = '$status_baru' WHERE id_pesanan = $id_pesanan");
    echo "<script>alert('Status pesanan diperbarui!'); window.location='admin.php';</script>";
}

// LOGIKA HAPUS PESANAN (BARU)
if (isset($_GET['action']) && $_GET['action'] == 'delete_pesanan' && isset($_SESSION['admin_logged_in'])) {
    $id_pesanan = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM tabel_pesanan WHERE id_pesanan = $id_pesanan");
    echo "<script>alert('Data pesanan berhasil dihapus secara permanen dari sistem!'); window.location='admin.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOIDCO - Admin Control Panel</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700;900&display=swap');
        :root { --bg-dark: #070314; --bg-glass: rgba(20, 10, 35, 0.7); --primary-neon: #B14AED; --accent-pink: #FF007A; --text-main: #F8F9FA; --text-dim: #9E8DB3; }
        body { font-family: 'Space Grotesk', sans-serif; background-color: var(--bg-dark); color: var(--text-main); margin: 0; padding: 0; min-height: 100vh; }
        header { background: var(--bg-glass); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(177, 74, 237, 0.2); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        header h2 { margin: 0; font-size: 24px; font-weight: 900; letter-spacing: 2px; background: linear-gradient(to right, #fff, var(--accent-pink)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-transform: uppercase; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .box-panel { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 20px; padding: 30px; backdrop-filter: blur(10px); margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .box-title { color: var(--primary-neon); margin-top: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; margin-bottom: 20px; }
        .form-grup { margin-bottom: 20px; }
        .form-grup label { display: block; margin-bottom: 8px; color: var(--text-main); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .form-grup input { width: 100%; padding: 12px; background: rgba(0, 0, 0, 0.5); border: 1px solid rgba(255, 255, 255, 0.1); color: white; border-radius: 10px; font-family: inherit; box-sizing: border-box; }
        .btn-neon { padding: 12px 25px; background: linear-gradient(45deg, var(--primary-neon), var(--accent-pink)); color: white; border: none; border-radius: 20px; font-weight: 900; text-transform: uppercase; cursor: pointer; transition: 0.3s; font-family: inherit; font-size: 12px; display: inline-flex; align-items: center; justify-content: center; }
        .btn-neon:hover { box-shadow: 0 5px 20px rgba(177, 74, 237, 0.4); transform: translateY(-2px); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        table th, table td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
        table th { color: var(--text-dim); text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        .img-preview { width: 60px; height: 60px; object-fit: contain; border-radius: 8px; background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); }
        .btn-hapus { background: var(--accent-pink); color: white; padding: 6px 12px; text-decoration: none; border-radius: 15px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s; }
        .btn-hapus:hover { box-shadow: 0 0 15px rgba(255, 0, 122, 0.5); }
        .login-wrapper { display: flex; justify-content: center; align-items: center; height: 100vh; }
        select { padding: 8px; background: rgba(0,0,0,0.5); color: white; border: 1px solid rgba(255,255,255,0.2); border-radius: 5px; font-family: inherit; height: 100%; box-sizing: border-box; }
        .aksi-wrapper { display: flex; gap: 8px; align-items: stretch; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['admin_logged_in'])) : ?>
    <div class="login-wrapper">
        <div class="box-panel" style="width: 100%; max-width: 400px; text-align: center;">
            <h2 style="margin: 0 0 10px 0; font-size: 28px; background: linear-gradient(to right, #fff, var(--primary-neon)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900;">SYS_ADMIN</h2>
            <form action="" method="POST">
                <div class="form-grup" style="text-align: left;">
                    <label>ID Sistem</label>
                    <input type="text" name="username" required autocomplete="off">
                </div>
                <div class="form-grup" style="text-align: left;">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login_admin" class="btn-neon" style="width: 100%;">Akses Panel</button>
            </form>
        </div>
    </div>
<?php else : ?>
    <header>
        <h2>VOIDCO_HQ / ADMIN</h2>
        <a href="admin.php?action=logout" style="color: var(--accent-pink); text-decoration: none; font-weight: 700; font-size: 14px; border: 1px solid var(--accent-pink); padding: 8px 15px; border-radius: 20px;">[X] TERMINATE SESSION</a>
    </header>

    <div class="container">
        <div class="box-panel">
            <h3 class="box-title">Modul Transaksi Masuk</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Nama & Alamat Pembeli</th>
                            <th>Rincian Pesanan</th>
                            <th>Total Belanja</th>
                            <th>Status Saat Ini</th>
                            <th>Manajemen Eksekusi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_pesanan = "SELECT * FROM tabel_pesanan ORDER BY id_pesanan DESC";
                        $result_pesanan = mysqli_query($koneksi, $query_pesanan);
                        while ($row_pesanan = mysqli_fetch_assoc($result_pesanan)) :
                        ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--primary-neon);">#ORD-<?php echo $row_pesanan['id_pesanan']; ?></td>
                            <td>
                                <strong><?php echo $row_pesanan['nama_penerima']; ?></strong><br>
                                <span style="font-size: 12px; color: var(--text-dim);"><?php echo $row_pesanan['alamat']; ?></span>
                            </td>
                            <td style="font-size: 12px; line-height: 1.5;">
                                <?php echo nl2br($row_pesanan['detail_pesanan']); ?>
                            </td>
                            <td style="font-weight: 900;">Rp <?php echo number_format($row_pesanan['total_belanja'], 0, ',', '.'); ?></td>
                            <td>
                                <?php 
                                    $warna_status = ($row_pesanan['status_pesanan'] == 'Selesai') ? '#2ecc71' : 'var(--accent-pink)';
                                ?>
                                <span style="color: <?php echo $warna_status; ?>; font-weight: bold;">
                                    <?php echo $row_pesanan['status_pesanan']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="aksi-wrapper">
                                    <form action="" method="POST" style="display: flex; gap: 5px; margin: 0;">
                                        <input type="hidden" name="id_pesanan" value="<?php echo $row_pesanan['id_pesanan']; ?>">
                                        <select name="status_pesanan">
                                            <option value="Menunggu Pembayaran" <?php if($row_pesanan['status_pesanan'] == 'Menunggu Pembayaran') echo 'selected'; ?>>Menunggu</option>
                                            <option value="Diproses" <?php if($row_pesanan['status_pesanan'] == 'Diproses') echo 'selected'; ?>>Diproses</option>
                                            <option value="Dikirim" <?php if($row_pesanan['status_pesanan'] == 'Dikirim') echo 'selected'; ?>>Dikirim</option>
                                            <option value="Selesai" <?php if($row_pesanan['status_pesanan'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn-neon" style="padding: 6px 12px;">Simpan</button>
                                    </form>
                                    <a href="admin.php?action=delete_pesanan&id=<?php echo $row_pesanan['id_pesanan']; ?>" class="btn-hapus" onclick="return confirm('Hapus pesanan ini secara permanen? Data yang dihapus tidak bisa dikembalikan.');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="box-panel">
            <h3 class="box-title">+ Rilis Produk Baru</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-grup">
                        <label>Nama Pakaian</label>
                        <input type="text" name="nama_produk" required placeholder="Cth: Void Graphic Tee">
                    </div>
                    <div class="form-grup">
                        <label>Harga (Hanya Angka)</label>
                        <input type="number" name="harga" required placeholder="Cth: 250000">
                    </div>
                </div>
                <div class="form-grup">
                    <label>File Aset Gambar</label>
                    <input type="file" name="gambar" required accept="image/*" style="padding: 9px;">
                </div>
                <button type="submit" name="tambah_produk" class="btn-neon">Upload Ke Database &rarr;</button>
            </form>
        </div>

        <div class="box-panel">
            <h3 class="box-title">Katalog Aktif</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Aset Visual</th>
                        <th>Nama Item</th>
                        <th>Harga Retail</th>
                        <th>Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM tabel_produk ORDER BY id_produk DESC";
                    $result = mysqli_query($koneksi, $query);
                    while ($row = mysqli_fetch_assoc($result)) :
                    ?>
                    <tr>
                        <td style="font-weight: 700; color: var(--text-dim);">#<?php echo $row['id_produk']; ?></td>
                        <td><img src="assets/images/<?php echo $row['gambar']; ?>" class="img-preview" alt="Gambar"></td>
                        <td style="font-weight: 700;"><?php echo $row['nama_produk']; ?></td>
                        <td style="color: var(--primary-neon); font-weight: 900;">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="admin.php?action=delete_produk&id=<?php echo $row['id_produk']; ?>" class="btn-hapus" onclick="return confirm('Peringatan: Aksi ini akan menghapus data secara permanen. Lanjutkan?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

</body>
</html>
