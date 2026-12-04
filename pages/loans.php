<?php
/*
 * pages/loans.php
 * Halaman peminjaman: form dengan satu header dan beberapa baris buku, plus
 * daftar peminjaman yang sudah tersimpan. Pola yang sama dengan pages/books.php.
 *
 * Tutorial singkat:
 * - Halaman boleh memanggil fungsi dari lebih dari satu file fitur. Di sini
 *   book_all() dipakai untuk mengisi pilihan buku.
 * - Input berbentuk array (book_id[] dan quantity[]) memungkinkan satu form
 *   mengirim banyak baris detail sekaligus. Dua baris cukup untuk contoh, di
 *   aplikasi sungguhan baris ditambah dengan JavaScript.
 */
require __DIR__ . '/../connection.php';

$errors = loan_handle_post();
$books  = book_all();
$loans  = loan_all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loans</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav><a href="books.php">Books</a><a href="loans.php">Loans</a></nav>
    <h1>Loans</h1>

    <?php foreach ($errors as $message): ?>
        <p class="error"><?= e($message) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <label>Borrower name</label>
        <input type="text" name="borrower_name" value="<?= e($_POST['borrower_name'] ?? '') ?>">
        <label>Date</label>
        <input type="date" name="loan_date" value="<?= e($_POST['loan_date'] ?? date('Y-m-d')) ?>">

        <?php for ($i = 0; $i < 2; $i++): ?>
            <label>Book <?= $i + 1 ?></label>
            <select name="book_id[]">
                <option value="">-- none --</option>
                <?php foreach ($books as $book): ?>
                    <option value="<?= (int) $book['id'] ?>"
                        <?= ((int) ($_POST['book_id'][$i] ?? 0) === (int) $book['id']) ? 'selected' : '' ?>>
                        <?= e($book['title']) ?> (stock <?= (int) $book['stock'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="quantity[]" min="0" value="<?= e((string) ($_POST['quantity'][$i] ?? 1)) ?>">
        <?php endfor; ?>

        <p><button type="submit">Save</button></p>
    </form>

    <table>
        <tr><th>#</th><th>Borrower</th><th>Date</th><th>Total books</th></tr>
        <?php foreach ($loans as $loan): ?>
            <tr>
                <td><?= (int) $loan['id'] ?></td>
                <td><?= e($loan['borrower_name']) ?></td>
                <td><?= e($loan['loan_date']) ?></td>
                <td><?= (int) $loan['total_books'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
