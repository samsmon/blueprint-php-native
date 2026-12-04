<?php
/*
 * db.php
 * Menyimpan koneksi ke database. Hanya ada satu fungsi, db(), yang dipanggil
 * oleh semua file di folder features/.
 *
 * Tutorial singkat:
 * 1. Ganti empat konstanta di bawah dengan data database kamu.
 * 2. Di file lain cukup tulis db()->prepare(...). Jangan membuat koneksi baru.
 *
 * Di Laravel, isi konstanta ini pindah ke file .env.
 */
const DB_HOST = 'localhost';
const DB_NAME = 'your_database';
const DB_USER = 'your_username';
const DB_PASS = 'your_password';

// Mengembalikan satu koneksi PDO yang dipakai bersama. Koneksi hanya dibuat
// sekali, pemanggilan berikutnya memakai koneksi yang sama.
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                // Error SQL dilempar sebagai exception, tidak diam-diam diabaikan.
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Hasil query berupa array dengan nama kolom sebagai key.
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    return $pdo;
}
