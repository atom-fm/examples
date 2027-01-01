# Product catalogue with native Atom

This standalone reference uses [Atom Framework 0.6](https://packagist.org/packages/atom-fm/framework), Atom Components and Atom View. It runs on PHP 8.4 with Composer 2 and PDO SQLite. From this directory run

```sh
composer install
composer demo
```

Open [Workshop Supply](http://127.0.0.1:8080/products). Add a product with an invalid price, correct the value, then edit or delete it.

Try [page two sorted by price](http://127.0.0.1:8080/products?sort=price&page=2). Search for `steel`, apply the filter, then use Back. The [list page](app/Pages/ProductsPage.php) declares its routes and uses [shared actions](../packages/catalogue/src/BrowsesProducts.php) to keep the controls and URL in sync.

The [PDO repository](../packages/catalogue/src/Products.php) creates `storage/catalogue.sqlite` with nine products on first use. All visitors see the same products. Set `CATALOGUE_DATABASE` to an absolute path to use a separate SQLite file. Stop the local server with Ctrl+C.

The [catalogue package](../packages/catalogue/) supplies the data access code, header and page templates. Keep the full checkout or use the standalone download from GitHub Actions.

## Run with FrankenPHP

Worker mode currently needs the local Atom Framework, Page and ORM changes.
The released packages pinned by this example still support `composer demo`.
With the worker-enabled packages installed, run the following from this directory.

```sh
frankenphp run --config Caddyfile
```

Open [the catalogue](http://127.0.0.1:8080/products). The local [Caddyfile](Caddyfile)
starts one PHP worker. The [entry point](public/index.php) boots the application
once and reuses it for up to 500 requests. Restart the server after editing PHP
or templates. Use `ATOM_BROWSER_TESTS=1` only when running the browser suite
with a disposable catalogue database.

## Follow the form submission

1. [CatalogueServices](app/CatalogueServices.php) scopes the Products service to one request so the page and its form action share a SQLite connection. [Application](app/Application.php) registers page discovery, CSRF middleware, component resources and Atom Client. [Layout](app/Components/CatalogueLayout.atom.html) loads MorphDOM and defines the update root.
2. [ProductFormPage](app/Pages/ProductFormPage.php) declares both routes. The route ID selects the product on the server. The page initializes the form before Atom binds posted fields through `#[FormModel]`.
3. The [shared template](../packages/catalogue/templates/ProductFormPage.atom.html) binds the model once. Each field uses its name for values and validation messages. The `csrf` attribute supplies the token.
4. [ProductForm](app/Forms/ProductForm.php) validates the submitted fields. The nested action `form.submit(false)` validates without saving. The Save button calls `form.submit(true)`, which uses the injected [Products](../packages/catalogue/src/Products.php) service and returns a redirect with a flash message.
5. [ProductsPage](app/Pages/ProductsPage.php) renders the catalogue and handles delete confirmation.

Compare the form with [Yii 2](https://github.com/atom-fm/examples/tree/main/yii2), [Yii 3](https://github.com/atom-fm/examples/tree/main/yii3) and [Symfony](https://github.com/atom-fm/examples/tree/main/symfony).

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also tests nested state. Native Atom posts state with actions. The test fixture separately saves the counter in the session so a full reload or a new tab can restore it.
