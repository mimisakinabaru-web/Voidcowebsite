<?php
session_start();
session_destroy();
echo "<script>alert('Sesi Anda telah diakhiri dengan aman. Sampai jumpa!'); window.location='index.php';</script>";
?>
