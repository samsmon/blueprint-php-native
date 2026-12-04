<?php
/*
 * connection.php
 * Satu-satunya file yang di-include oleh halaman. Isinya hanya memuat db.php,
 * helper.php, dan semua file di features/.
 * (Di project tugas besar, file ini setara dengan koneksi.php.)
 *
 * Tutorial singkat:
 * - Di awal setiap file di pages/ tulis:
 *       require __DIR__ . '/../connection.php';
 * - Setiap membuat file fitur baru, tambahkan satu baris require_once di bawah.
 *
 * Di Laravel, pemuatan file ini dilakukan otomatis oleh autoloader.
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/features/book.php';
require_once __DIR__ . '/features/loan.php';
