# Product catalogue and Field Notes with Laravel 12

This example uses [atom-fm/laravel](https://packagist.org/packages/atom-fm/laravel). Use PHP 8.4 with Intl, Mbstring and PDO SQLite, and Composer 2.

```sh
composer install
composer demo
```

Open the [product catalogue](http://127.0.0.1:8080/products). Try an invalid price, then correct it and save. The [page](app/Pages/ProductFormPage.php), [form](app/Workshop/ProductForm.php) and [template](resources/views/catalogue/form.atom.html) show how validation and saving work.

Open [Field Notes](http://127.0.0.1:8080/). Try a two-character note to trigger validation, then save a longer note and open the archive. Reload to check that the note persists.

The [PDO repository](catalogue/Products.php) creates `catalogue/products.sqlite` with two products on first use. All visitors see the same products. Set `CATALOGUE_DATABASE` to an absolute path to use a separate SQLite file. Field Notes still uses the browser session. Stop the server with Ctrl+C.

## Follow a request

Start with the [page](app/Pages/NotesPage.php) and the [template](resources/views/notes.blade.php). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
