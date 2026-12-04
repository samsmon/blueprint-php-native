<?php
/*
 * pages/books.php
 * Halaman daftar buku beserta form tambah, ubah, dan hapus. Hanya HTML dan
 * pemanggilan fungsi dari features/book.php. Tidak ada SQL di sini.
 *
 * Tutorial singkat, urutan di file ini:
 * 1. require connection.php supaya semua fungsi tersedia.
 * 2. Panggil book_handle_post() paling awal. Kalau form berhasil, fungsi ini
 *    langsung redirect, kalau gagal ia mengembalikan daftar error.
 * 3. Ambil data yang akan ditampilkan.
 * 4. Cetak HTML. Semua nilai dari data dibungkus e().
 *
 * Form memakai method="post" tanpa action, jadi dikirim ke halaman ini sendiri.
 * Untuk mengubah buku, buka books.php?edit=ID.
 */
require __DIR__ . '/../connection.php';

$errors = book_handle_post();

// Kalau ada ?edit=ID, form diisi dengan data buku itu.
$edit = isset($_GET['edit']) ? book_find((int) $_GET['edit']) : null;

// Setelah validasi gagal, isi form tetap seperti yang diketik user.
$form = $_POST ?: ($edit ?? []);

// Kotak pencarian: ?q=kata. Tanpa kata kunci, tampilkan semua buku.
$q     = trim($_GET['q'] ?? '');
$books = $q !== '' ? book_search($q) : book_all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav><a href="books.php">Books</a><a href="loans.php">Loans</a></nav>
    <h1>Books</h1>

    <?php foreach ($errors as $message): ?>
        <p class="error"><?= e($message) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <?php if ($edit): ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
        <?php endif; ?>

        <label>Title</label>
        <input type="text" name="title" value="<?= e($form['title'] ?? '') ?>" required>
        <label>Author</label>
        <input type="text" name="author" value="<?= e($form['author'] ?? '') ?>" required>
        <label>Stock</label>
        <input type="number" name="stock" min="0" value="<?= e((string) ($form['stock'] ?? 0)) ?>">
        <p><button type="submit"><?= $edit ? 'Update' : 'Add' ?></button></p>
    </form>

    <form method="get">
        <input type="text" name="q" placeholder="Search title or author" value="<?= e($q) ?>">
        <button type="submit">Search</button>
    </form>
    <p>Total books in database: <?= book_count() ?></p>

    <table>
        <tr><th>Title</th><th>Author</th><th>Stock</th><th>Action</th></tr>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= e($book['title']) ?></td>
                <td><?= e($book['author']) ?></td>
                <td><?= (int) $book['stock'] ?></td>
                <td>
                    <a href="books.php?edit=<?= (int) $book['id'] ?>">Edit</a>
                    <form method="post" style="display:inline" onsubmit="return confirm('Delete this book?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
