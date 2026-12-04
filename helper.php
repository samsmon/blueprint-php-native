<?php
/*
 * helper.php
 * Dua fungsi kecil yang dipakai di banyak halaman.
 *
 * Tutorial singkat:
 * - e() dipakai setiap kali menampilkan data dari database atau dari user:
 *   <?= e($row['title']) ?>. Tanpa ini, input berisi <script> akan dijalankan
 *   browser (serangan XSS). Di Laravel, {{ }} pada Blade melakukan hal yang sama.
 * - redirect() dipakai setelah form berhasil disimpan, supaya menekan refresh
 *   tidak mengirim ulang form yang sama.
 */

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit; // tanpa exit, kode di bawahnya tetap berjalan
}
