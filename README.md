# Atom framework examples

[![Browser tests](https://github.com/atom-fm/examples/actions/workflows/browser.yml/badge.svg)](https://github.com/atom-fm/examples/actions/workflows/browser.yml)

Pick a framework to see how Atom Pages, View, Components and Client work together.
Each folder contains a complete application with its own templates and a Composer lockfile using released packages.

| Framework | Example | Storage | Source |
| --- | --- | --- | --- |
| [Atom 0.5](atom/) | Product catalogue | Session | [Page](atom/app/Pages/ProductFormPage.php) · [Template](atom/app/Pages/ProductFormPage.atom.html) |
| [Yii 1.1](yii1/) | Product catalogue | Session | [Page](yii1/src/ProductFormPage.php) · [Template](yii1/views/products/form.atom.html) |
| [Yii 2](yii2/) | Product catalogue | Session | [Page](yii2/src/ProductFormPage.php) · [Template](yii2/views/products/form.atom.html) |
| [Yii 3](yii3/) | Product catalogue | SQLite | [Page](yii3/src/Web/Catalogue/ProductFormPage.php) · [Template](yii3/src/Web/Catalogue/form.atom.html) |
| [Symfony 7.4](symfony/) | Product catalogue | SQLite | [Page](symfony/src/Page/ProductFormPage.php) · [Template](symfony/src/View/form.atom.html) |
| [Laravel 12](laravel/) | Field Notes | Session | [Page](laravel/app/Pages/NotesPage.php) · [Template](laravel/resources/views/notes.blade.php) |
| [Slim 4](slim/) | Field Notes | Session | [Page](slim/app/Pages/FieldNotesPage.php) · [Template](slim/app/Views/FieldNotes.atom.html) |

## Run an example

[Download the repository](https://github.com/atom-fm/examples/archive/refs/heads/main.zip) or download one app from the artifacts of a [successful browser run](https://github.com/atom-fm/examples/actions/workflows/browser.yml).
Extract the ZIP and open a terminal in the app folder containing `composer.json`.

Use PHP 8.4, Composer 2, Intl and Mbstring. Yii 3 and Symfony also need PDO SQLite.
Yii 2 uses Asset Packagist for browser dependencies.

```sh
composer install
# Only for Yii 3 and Symfony
composer populate
# For every app
composer demo
```

Open [the catalogue](http://127.0.0.1:8080/products) or [Field Notes](http://127.0.0.1:8080/).
Run one demo at a time on port 8080. Stop it with Ctrl+C.
The setup scripts create local configuration where needed and preserve existing keys.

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
