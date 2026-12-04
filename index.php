<?php
/*
 * index.php
 * Halaman awal project. Saat folder ini dibuka di browser, user langsung
 * diarahkan ke halaman utama, yaitu pages/books.php.
 *
 * Tutorial singkat:
 * - Ganti tujuan redirect di bawah kalau halaman utama project kamu berbeda.
 * - exit wajib ada setelah header() supaya kode di bawahnya tidak ikut jalan.
 */
header('Location: pages/books.php');
exit;
