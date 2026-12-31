# Product catalogue with Yii 1.1

This example uses [atom-fm/yii1](https://packagist.org/packages/atom-fm/yii1). Use PHP 8.4 with Intl, Mbstring and PDO SQLite, and Composer 2.

```sh
composer install
composer demo
```

Open [Product catalogue](http://127.0.0.1:8080/products). Add a product with an invalid price to see validation. Correct it, save, edit the product and delete it.

Try [page two sorted by price](http://127.0.0.1:8080/products?sort=price&page=2). Search for `steel`, apply the filter, then use Back. The [list page](src/Pages/ProductsPage.php) declares its routes and uses [shared actions](../packages/catalogue/src/BrowsesProducts.php) to keep the controls and URL in sync.

The [PDO repository](../packages/catalogue/src/Products.php) creates `storage/catalogue.sqlite` with nine products on first use. All visitors see the same products. Set `CATALOGUE_DATABASE` to an absolute path to use a separate SQLite file. Stop the server with Ctrl+C.

The [catalogue package](../packages/catalogue/) supplies the data access code, header and page templates. Keep the full checkout or use the standalone download from GitHub Actions.

## Follow a request

[CataloguePage](src/Pages/CataloguePage.php) receives `Products` through its constructor.
The [application entry point](public/index.php) registers it with Atom DI through the optional Yii 1 page factory.
When a filter changes the URL, the new page instance shares the same repository for the rest of that request.

Start with the [page](src/Pages/ProductFormPage.php) and the [template](../packages/catalogue/templates/ProductFormPage.atom.html). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
