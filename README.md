# Atom framework examples

[![Browser tests](https://github.com/atom-fm/examples/actions/workflows/browser.yml/badge.svg)](https://github.com/atom-fm/examples/actions/workflows/browser.yml)

All seven apps serve the same product catalogue at /products. Compare the form templates and see how each framework handles validation, storage and redirects.
The apps use released Atom packages and one local [catalogue package](packages/catalogue/). Keep the repository layout intact for development. Each CI download includes the package inside the app.

| Framework | Example | Storage | Source |
| --- | --- | --- | --- |
| [Atom 0.5](atom/) | Product catalogue | SQLite | [Page](atom/app/Pages/ProductFormPage.php) |
| [Yii 1.1](yii1/) | Product catalogue | SQLite | [Page](yii1/src/ProductFormPage.php) |
| [Yii 2](yii2/) | Product catalogue | SQLite | [Page](yii2/src/ProductFormPage.php) |
| [Yii 3](yii3/) | Product catalogue | SQLite | [Page](yii3/src/Web/Catalogue/ProductFormPage.php) |
| [Symfony 7.4](symfony/) | Product catalogue | SQLite | [Page](symfony/src/Page/ProductFormPage.php) |
| [Laravel 12](laravel/) | Product catalogue | SQLite | [Page](laravel/app/Pages/ProductFormPage.php) |
| [Slim 4](slim/) | Product catalogue | SQLite | [Page](slim/app/Pages/ProductFormPage.php) |

## Run an example

[Download the repository](https://github.com/atom-fm/examples/archive/refs/heads/main.zip) or download one app from the artifacts of a [successful browser run](https://github.com/atom-fm/examples/actions/workflows/browser.yml).
Extract the ZIP and open a terminal in the app folder containing `composer.json`.

Use PHP 8.4, Composer 2, Intl, Mbstring and PDO SQLite.
Yii 2 uses Asset Packagist for browser dependencies.

```sh
composer install
composer demo
```

Open [the catalogue](http://127.0.0.1:8080/products).
Run one demo at a time on port 8080. Stop it with Ctrl+C.
The setup scripts create local configuration where needed and preserve existing keys.

## Shared catalogue

The [PDO repository](packages/catalogue/src/Products.php), [product](packages/catalogue/src/Product.php), [prices](packages/catalogue/src/Price.php), [schema](packages/catalogue/schema.sql), [page templates](packages/catalogue/templates/) and [header](packages/catalogue/components/CatalogueHeader.atom.html) live in one local Composer package. Each framework provides its layout, routing, validation and actions.

To export one app from a checkout, run `node tools/export.mjs yii2 dist/yii2` with Node.js 22, Git and Composer. Use a new output directory. The exporter copies tracked sources, bundles the package and adjusts the lockfile. CI installs and tests a separate copy before uploading the clean download.

The first catalogue request creates a local `storage/catalogue.sqlite` outside the public directory and inserts two sample products. Changes persist across browser sessions and server restarts. Clearing all products leaves an empty catalogue. To start fresh, stop the server and move the file aside.

Upgrading an existing example? Stop the server and move `catalogue/products.sqlite` to `storage/catalogue.sqlite` before the first request. Keep a backup and avoid overwriting an existing database.

Set `CATALOGUE_DATABASE` to an absolute SQLite file path before starting the server to use another database. The examples leave previous session data and the old Yii 3 and Symfony databases untouched. To reuse a compatible existing product table, point this variable at a copy of the old database. After upgrading Symfony from the Doctrine example, move any old generated containers out of `var/cache` before installing.

## HTTP benchmark

After installing all seven apps, run `node benchmarks/run.mjs` to compare the shared catalogue. See the [methodology](benchmarks/README.md) and a [local comparison](benchmarks/comparison.md).

## Browser tests

From a repository checkout, install the app dependencies as above. Use Node.js 22 for the test runner.

```sh
cd tests
npm ci
npx playwright install chromium
npm test -- yii2
```

Use the folder name to select an app, or run `npm test` after installing all seven.
On Windows, if PHP uses a batch wrapper, set `$env:PHP_BINARY = php -r 'echo PHP_BINARY;'` in PowerShell.
The runner starts temporary servers, uses isolated databases and exercises validation, navigation, nested actions, state restoration and MorphDOM.

See [LICENSE](LICENSE) and the [Yii application license](yii3/LICENSE-YII.md).
