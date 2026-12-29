# Product catalogue with Symfony 7.4

This example uses [atom-fm/symfony](https://packagist.org/packages/atom-fm/symfony). Use PHP 8.4 with Intl and Mbstring plus PDO SQLite, and Composer 2.

```sh
composer install
composer populate
composer demo
```

Open [Product catalogue](http://127.0.0.1:8080/products). Add a product with an invalid price to see validation. Correct it, save, edit the product and delete it.

The populate command runs migrations and adds three sample products to the local SQLite database. Stop the server with Ctrl+C.

## Follow a request

Start with the [page](src/Page/ProductFormPage.php) and the [template](src/View/form.atom.html). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
