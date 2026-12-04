-- schema.sql
-- Struktur tabel untuk contoh ini. Jalankan sekali pada database yang masih kosong.
--
-- Tutorial singkat:
-- 1. Buat database kosong di MySQL, lalu import file ini.
-- 2. Gunakan ENGINE=InnoDB. Transaksi dan foreign key tidak berfungsi di MyISAM.
-- 3. loans adalah header, loan_items adalah detail. Satu loan punya banyak item.
--
-- Di Laravel, file seperti ini disebut migration.

CREATE TABLE books (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    title   VARCHAR(150) NOT NULL,
    author  VARCHAR(100) NOT NULL,
    stock   INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE loans (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    borrower_name  VARCHAR(100) NOT NULL,
    loan_date      DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE loan_items (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    loan_id   INT NOT NULL,
    book_id   INT NOT NULL,
    quantity  INT NOT NULL,
    FOREIGN KEY (loan_id) REFERENCES loans(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
) ENGINE=InnoDB;
