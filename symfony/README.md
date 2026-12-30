# Product catalogue with Symfony 7.4

This example uses [atom-fm/symfony](https://packagist.org/packages/atom-fm/symfony). Use PHP 8.4 with Intl and Mbstring plus PDO SQLite, and Composer 2.

```sh
composer install
composer demo
```

Open [Product catalogue](http://127.0.0.1:8080/products). Add a product with an invalid price to see validation. Correct it, save, edit the product and delete it.

The [PDO repository](../packages/catalogue/src/Products.php) creates `catalogue/products.sqlite` with two products on first use. All visitors see the same products. Set `CATALOGUE_DATABASE` to an absolute path to use a separate SQLite file. Stop the server with Ctrl+C.

The [catalogue package](../packages/catalogue/) supplies the data access code, header and page templates. Keep the full checkout or use the standalone download from GitHub Actions.

## Follow a request

Start with the [page](src/Page/ProductFormPage.php) and the [template](../packages/catalogue/templates/ProductFormPage.atom.html). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
