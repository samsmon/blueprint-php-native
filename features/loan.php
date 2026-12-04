<?php
/*
 * features/loan.php
 * Contoh transaksi dengan header dan detail: satu peminjaman (loans) berisi
 * beberapa buku (loan_items). Ini bukan modul penjualan. File ini hanya
 * menunjukkan pola yang kamu butuhkan di fitur transaksimu sendiri.
 *
 * Tutorial singkat:
 * 1. Penyimpanan ke beberapa tabel dibungkus transaksi database. Kalau satu
 *    langkah gagal, semua langkah dibatalkan, jadi tidak ada header tanpa detail.
 * 2. Aturan bisnis (stok harus cukup) diperiksa di dalam transaksi, sesudah baris
 *    stok dikunci dengan FOR UPDATE.
 * 3. Data yang sudah tersimpan tidak dihapus lewat halaman ini.
 *
 * Di Laravel: DB::transaction(function () { ... }).
 * Padanan nama: loan_all() = Loan::all(), loan_create() = Loan::create() di
 * dalam DB::transaction().
 */

function loan_all(): array
{
    $sql = 'SELECT l.id, l.borrower_name, l.loan_date, SUM(i.quantity) AS total_books
            FROM loans l
            LEFT JOIN loan_items i ON i.loan_id = l.id
            GROUP BY l.id
            ORDER BY l.id DESC';
    return db()->query($sql)->fetchAll();
}

// $items berbentuk [['book_id' => 1, 'quantity' => 2], ...]
function loan_create(string $borrower, string $date, array $items): void
{
    $pdo = db();

    // Mulai transaksi. Belum ada yang permanen sampai commit() dipanggil.
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare('INSERT INTO loans (borrower_name, loan_date) VALUES (?, ?)');
        $stmt->execute([$borrower, $date]);
        $loanId = (int) $pdo->lastInsertId();

        foreach ($items as $item) {
            // FOR UPDATE mengunci baris buku ini sampai transaksi selesai, sehingga
            // dua user tidak bisa mengambil sisa stok terakhir secara bersamaan.
            $stmt = $pdo->prepare('SELECT stock FROM books WHERE id = ? FOR UPDATE');
            $stmt->execute([$item['book_id']]);
            $stock = $stmt->fetchColumn();

            // Exception di sini akan ditangkap di bawah dan memicu rollBack().
            if ($stock === false || $stock < $item['quantity']) {
                throw new RuntimeException('Not enough stock for book #' . $item['book_id'] . '.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO loan_items (loan_id, book_id, quantity) VALUES (?, ?, ?)'
            );
            $stmt->execute([$loanId, $item['book_id'], $item['quantity']]);

            $stmt = $pdo->prepare('UPDATE books SET stock = stock - ? WHERE id = ?');
            $stmt->execute([$item['quantity'], $item['book_id']]);
        }

        // Semua langkah berhasil, simpan secara permanen.
        $pdo->commit();
    } catch (Throwable $ex) {
        // Ada yang gagal, batalkan semua perubahan sejak beginTransaction().
        $pdo->rollBack();
        throw $ex;
    }
}

function loan_validate(string $borrower, string $date, array $items): array
{
    $errors = [];
    if ($borrower === '') {
        $errors[] = 'Borrower name is required.';
    }
    // Cek tanggalnya benar-benar ada, bukan hanya tidak kosong.
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        $errors[] = 'Date is not valid.';
    }
    if (count($items) === 0) {
        $errors[] = 'Pick at least one book.';
    }
    return $errors;
}

function loan_handle_post(): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return [];
    }

    $borrower = trim($_POST['borrower_name'] ?? '');
    $date     = trim($_POST['loan_date'] ?? '');

    // Form mengirim dua array sejajar: book_id[] dan quantity[].
    // Baris yang kosong dibuang, sisanya dijadikan daftar item.
    $items = [];
    foreach (($_POST['book_id'] ?? []) as $i => $bookId) {
        $quantity = (int) ($_POST['quantity'][$i] ?? 0);
        if ((int) $bookId > 0 && $quantity > 0) {
            $items[] = ['book_id' => (int) $bookId, 'quantity' => $quantity];
        }
    }

    $errors = loan_validate($borrower, $date, $items);
    if ($errors) {
        return $errors;
    }

    try {
        loan_create($borrower, $date, $items);
    } catch (RuntimeException $ex) {
        // Pesan dari aturan bisnis kita sendiri, aman ditampilkan ke user.
        // Error database (PDOException) sengaja tidak ditangkap di sini.
        return [$ex->getMessage()];
    }

    redirect('loans.php');
}
