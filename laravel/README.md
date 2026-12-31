# Product catalogue with Laravel 12

This example uses [atom-fm/laravel](https://packagist.org/packages/atom-fm/laravel). Use PHP 8.4 with Intl, Mbstring and PDO SQLite, and Composer 2.

```sh
composer install
composer demo
```

Open the [product catalogue](http://127.0.0.1:8080/products). Try an invalid price, then correct it and save. The [page](app/Pages/ProductFormPage.php), [form](app/Workshop/ProductForm.php) and [template](../packages/catalogue/templates/ProductFormPage.atom.html) show how validation and saving work.

Try [page two sorted by price](http://127.0.0.1:8080/products?sort=price&page=2). Search for `steel`, apply the filter, then use Back. The [list page](app/Pages/ProductsPage.php) declares its routes and uses [shared actions](../packages/catalogue/src/BrowsesProducts.php) to keep the controls and URL in sync.

The [PDO repository](../packages/catalogue/src/Products.php) creates `storage/catalogue.sqlite` with nine products on first use. All visitors see the same products. Set `CATALOGUE_DATABASE` to an absolute path to use a separate SQLite file. Stop the server with Ctrl+C.

The [catalogue package](../packages/catalogue/) supplies the data access code, header and page templates. Keep the full checkout or use the standalone download from GitHub Actions.

The catalogue is also the home page at [/](http://127.0.0.1:8080/). The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) checks validation, product changes, nested state and session isolation.
