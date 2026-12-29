# Product catalogue with Yii 1.1

This example uses [atom-fm/yii1](https://packagist.org/packages/atom-fm/yii1). Use PHP 8.4 with Intl and Mbstring, and Composer 2.

```sh
composer install
composer demo
```

Open [Product catalogue](http://127.0.0.1:8080/products). Add a product with an invalid price to see validation. Correct it, save, edit the product and delete it.

Data lives in your browser session. Use a private window for a fresh session. Stop the server with Ctrl+C.

## Follow a request

Start with the [page](src/ProductFormPage.php) and the [template](views/products/form.atom.html). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
