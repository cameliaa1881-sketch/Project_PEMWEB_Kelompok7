<?php
/**
 * Koneksi database — sesuaikan jika setting XAMPP kamu berbeda.
 * Default XAMPP: host localhost, user root, password kosong.
 */
$DB_HOST = 'localhost';
$DB_NAME = 'meongspa';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(
        '<div style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:24px;border:1px solid #f0c6c6;background:#fbeaea;border-radius:12px;color:#8a2f2f">'
        . '<h2 style="margin-top:0">Koneksi database gagal</h2>'
        . '<p>' . htmlspecialchars($e->getMessage()) . '</p>'
        . '<p>Pastikan: (1) XAMPP MySQL sudah <b>Start</b>, (2) database <code>meongspa</code> sudah diimpor lewat phpMyAdmin dari file <code>database/meongspa.sql</code>.</p>'
        . '</div>'
    );
}
