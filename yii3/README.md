# Product catalogue with Yii 3

This example uses [atom-fm/yii3](https://packagist.org/packages/atom-fm/yii3). Use PHP 8.4 with Intl and Mbstring plus PDO SQLite, and Composer 2.

```sh
composer install
composer populate
composer demo
```

Open [Product catalogue](http://127.0.0.1:8080/products). Add a product with an invalid price to see validation. Correct it, save, edit the product and delete it.

The populate command runs migrations and adds three sample products to the local SQLite database. Stop the server with Ctrl+C.

## Follow a request

Start with the [page](src/Web/Catalogue/ProductFormPage.php) and the [template](src/Web/Catalogue/form.atom.html). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
