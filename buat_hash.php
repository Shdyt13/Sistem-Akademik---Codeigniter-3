<?php
// Membuat hash yang aman
echo "Hash untuk admin (password: admin123): <br>";
echo password_hash('admin123', PASSWORD_DEFAULT);
echo "<hr>";

echo "Hash untuk dosen1 (password: dosen123): <br>";
echo password_hash('dosen123', PASSWORD_DEFAULT);
echo "<hr>";

echo "Hash untuk mhs1 (password: mhs123): <br>";
echo password_hash('mahasiswa22', PASSWORD_DEFAULT);
echo "<hr>";
?>