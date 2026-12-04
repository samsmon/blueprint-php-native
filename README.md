# PHP Native Blueprint

A small reference project for the web programming practicum. It shows the
structure and the key points of a plain PHP app (no framework) so the move to
Laravel feels familiar. It is not a template to copy: the example domain (a mini
library) is deliberately different from the course assignment. Build your own
features by following the pattern.

Requires PHP 8.1+ and MySQL/MariaDB (InnoDB).

## Run it

1. Create an empty database and import `database/schema.sql`.
2. Replace the placeholder values in `db.php`.
3. From this folder run `php -S localhost:8000`, then open
   `http://localhost:8000`, which redirects to `pages/books.php`.

## Structure

```
index.php           entry point: redirects to pages/books.php
db.php              database connection (placeholder values)
helper.php          e() to escape output, redirect()
connection.php      the one file a page includes; loads everything above
features/           one file per feature: CRUD functions and request handling, no HTML
pages/              one file per page: HTML only, no SQL
database/schema.sql tables
```

Page flow: `pages/x.php` includes `connection.php`, calls `x_handle_post()` at the
top, then prints HTML using the data functions from `features/x.php`.

Every file starts with a comment (in Indonesian) saying what the file is for and
a short walkthrough. The code itself is in English.

## Key points

| Point | Where | Laravel equivalent |
|---|---|---|
| Connection values in one place | `db.php` | `.env`, `config/database.php` |
| One include for everything | `connection.php` | autoloading |
| No SQL in pages, no HTML in feature files | whole project | MVC separation |
| Prepared statements | `features/book.php` | Eloquent / query builder |
| Server-side validation returning messages | `book_validate()` | `$request->validate()` |
| Escape every output | `e()` | `{{ }}` in Blade |
| Redirect after POST | `redirect()` | `return redirect()` |
| Handle database errors (foreign key) | `book_handle_post()` | exception handling |
| Transaction over several tables | `loan_create()` | `DB::transaction()` |
| Business rule inside the transaction, row lock | `loan_create()` | same |
| Schema as a script | `schema.sql` | migrations |
| Repeated `<head>` and nav in every page | `pages/*.php` | Blade layouts |

## Left out on purpose

Login, reports, deleting transactions, journals, sales. Those are your job.
Questions to think about while you build them: which writes must be in one
transaction, which rules must be checked before saving, and what should never be
deleted.
