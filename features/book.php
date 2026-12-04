<?php
/*
 * features/book.php
 * Semua urusan data buku: query database, validasi, dan membaca request POST.
 * Tidak ada HTML di file ini.
 *
 * Tutorial singkat, urutan membaca file ini:
 * 1. Fungsi book_*() adalah operasi CRUD ke database (di Laravel: Model).
 * 2. book_validate() memeriksa input dan mengembalikan daftar pesan error.
 * 3. book_handle_post() dipanggil di bagian atas pages/books.php. Fungsi ini
 *    membaca $_POST, memvalidasi, memanggil fungsi CRUD, lalu redirect
 *    (di Laravel: Controller).
 *
 * Aturan: file di features/ tidak boleh berisi HTML, file di pages/ tidak
 * boleh berisi SQL. Untuk fitur baru, ikuti pola yang sama dengan file ini.
 */

function book_all(): array
{
    return db()->query('SELECT * FROM books ORDER BY title')->fetchAll();
}

function book_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM books WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

// Selalu pakai prepared statement (tanda tanya + execute). Jangan menempelkan
// nilai dari $_POST langsung ke string SQL, karena itu membuka SQL injection.
function book_create(array $data): void
{
    $stmt = db()->prepare('INSERT INTO books (title, author, stock) VALUES (?, ?, ?)');
    $stmt->execute([$data['title'], $data['author'], $data['stock']]);
}

function book_update(int $id, array $data): void
{
    $stmt = db()->prepare('UPDATE books SET title = ?, author = ?, stock = ? WHERE id = ?');
    $stmt->execute([$data['title'], $data['author'], $data['stock'], $id]);
}

function book_delete(int $id): void
{
    $stmt = db()->prepare('DELETE FROM books WHERE id = ?');
    $stmt->execute([$id]);
}

// Validasi harus dilakukan di server. Atribut "required" di HTML hanya saran
// untuk browser dan mudah dilewati. Hasilnya daftar pesan, kosong berarti valid.
// Di Laravel: $request->validate([...]).
function book_validate(array $data): array
{
    $errors = [];
    if ($data['title'] === '') {
        $errors[] = 'Title is required.';
    }
    if ($data['author'] === '') {
        $errors[] = 'Author is required.';
    }
    if ($data['stock'] < 0) {
        $errors[] = 'Stock cannot be negative.';
    }
    return $errors;
}

// Dipanggil di bagian paling atas halaman. Kalau request bukan POST, tidak
// melakukan apa-apa. Kalau gagal validasi, mengembalikan daftar error untuk
// ditampilkan. Kalau berhasil, langsung redirect.
function book_handle_post(): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return [];
    }

    $action = $_POST['action'] ?? 'create';

    if ($action === 'delete') {
        try {
            book_delete((int) ($_POST['id'] ?? 0));
        } catch (PDOException $ex) {
            // Buku yang sudah pernah dipinjam ditahan oleh foreign key.
            // Tangkap errornya dan tampilkan pesan, jangan biarkan halaman crash.
            return ['This book cannot be deleted because it has loan records.'];
        }
        redirect('books.php');
    }

    $data = [
        'title'  => trim($_POST['title'] ?? ''),
        'author' => trim($_POST['author'] ?? ''),
        'stock'  => (int) ($_POST['stock'] ?? 0),
    ];

    $errors = book_validate($data);
    if ($errors) {
        return $errors;
    }

    if ($action === 'update') {
        book_update((int) ($_POST['id'] ?? 0), $data);
    } else {
        book_create($data);
    }
    redirect('books.php');
}
