<?php
try {
    // Buat koneksi ke database menggunakan PDO
    $host = 'localhost';
    $dbname = 'universitas';
    $username = 'root';
    $password = '';

    // Membuat objek PDO
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set mode error ke exception
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Tes koneksi
    echo "Koneksi ke database berhasil!";
} catch (PDOException $e) {
    echo "Koneksi atau query bermasalah: " . $e->getMessage();
    die();
}
?>