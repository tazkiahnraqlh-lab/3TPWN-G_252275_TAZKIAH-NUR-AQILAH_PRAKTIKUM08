
<?php
// buat-hash.php - jalankan sekali, lalu salin SQL hasilnya
$hash = password_hash("admin123", PASSWORD_DEFAULT);

echo "<pre>INSERT INTO pengguna (username, nama, sandi, peran)
VALUES ('admin', 'Idris', '" . $hash . "', 'admin');</pre>";
