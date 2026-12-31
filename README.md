# One product catalogue, seven PHP frameworks

[![Browser tests](https://github.com/atom-fm/examples/actions/workflows/browser.yml/badge.svg)](https://github.com/atom-fm/examples/actions/workflows/browser.yml)

This repository shows how to use **Atom View and Atom Components in an existing PHP application**. Pick a framework you know and try the catalogue. You can keep its routing, validation and session handling while using Atom templates for the interface.

All seven apps share the same product list, edit form and SQLite repository. The native Atom app is a reference for comparison. Each framework integration connects those templates to its own PHP pages and forms. Atom Client and MorphDOM update the page after a server action without requiring a JavaScript build.

[Run an example](#run-an-example) · [Explore the templates](#how-the-templates-work) · [Follow a save](#what-happens-when-you-save)

| Framework and setup | Edit page |
| --- | --- |
| [Atom 0.6](atom/) | [ProductFormPage.php](atom/app/Pages/ProductFormPage.php) |
| [Yii 1.1](yii1/) | [ProductFormPage.php](yii1/src/Pages/ProductFormPage.php) |
| [Yii 2](yii2/) | [ProductFormPage.php](yii2/src/Pages/ProductFormPage.php) |
| [Yii 3](yii3/) | [ProductFormPage.php](yii3/src/Pages/ProductFormPage.php) |
| [Symfony 7.4](symfony/) | [ProductFormPage.php](symfony/src/Pages/ProductFormPage.php) |
| [Laravel 12](laravel/) | [ProductFormPage.php](laravel/app/Pages/ProductFormPage.php) |
| [Slim 4](slim/) | [ProductFormPage.php](slim/app/Pages/ProductFormPage.php) |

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

## Where to find the code

Start in `app/` for Atom, Laravel and Slim or `src/` for Yii and Symfony.

| Directory | What to look for |
| --- | --- |
| `Pages/` | `ProductsPage` and `ProductFormPage` declare routes and initialize page data. |
| `Forms/` | `ProductForm` validates and saves edits. |
| `Models/` | Yii 1, Yii 3 and Symfony keep a separate `ProductInput` here. |
| `Components/` | `CatalogueLayout.php` and its matching template wrap the catalogue. |

The catalogue pages use attributes from `Atom\Page`, including `#[PageRoute]` and `#[FromRoute]`. A page named `ProductsPage` renders [ProductsPage.atom.html](packages/catalogue/templates/ProductsPage.atom.html). The six adapters use the configured template directory. [Native Atom](atom/app/Pages/CataloguePage.php) applies the same naming rule in the base page because the templates live outside the app.

## How the list follows the URL

Open [the second page sorted by price](http://127.0.0.1:8080/products?sort=price&page=2). Search for "steel" and click **Apply**. The list returns to page one and the URL becomes `/products?q=steel&sort=price`. Copy that URL into another tab or press Back to restore the previous view.

Each app discovers PHP pages with `#[PageRoute]` attributes. Compare [Atom](atom/app/Pages/ProductsPage.php) with [Yii 2](yii2/src/Pages/ProductsPage.php). Both use [BrowsesProducts](packages/catalogue/src/BrowsesProducts.php) to map `q`, `sort` and `page` to PHP properties with `#[Uri]`. Actions change those properties and Atom Client updates the address bar while MorphDOM updates the list. With JavaScript disabled, the server redirects to the updated URL.

[ProductList](packages/catalogue/src/ProductList.php) searches names and descriptions, sorts by newest, name or price, and shows six products per page. Existing databases keep their contents. Add more products if you have fewer than seven and want to try pagination.

## How the templates work

Open the [product list](packages/catalogue/templates/ProductsPage.atom.html). This is the same file in all seven apps.

~~~html
<CatalogueHeader title="Product catalogue" description="Tools and everyday supplies for the workshop.">
    <Button href="/products/new" atom:navigate variant="primary">Add product</Button>
</CatalogueHeader>
~~~

[Atom View](https://github.com/atom-fm/view) renders `.atom.html` files on the server. You can mix HTML, component tags and PHP expressions. The [header](packages/catalogue/components/CatalogueHeader.atom.html) is itself a template. It prints the title with `{{ $title }}`, which escapes the text, and places the button where it finds `<Slot />`. The edit page reuses that header without a button.

[Atom Components](https://github.com/atom-fm/components) supplies the button, cards, form controls and confirmation dialog. Each app supplies its own layout. Try changing the title in the shared template, then open the catalogue in a second framework.

## What happens when you save?

Edit a product, enter `abc` for the price and click **Save product**. The form keeps your input and shows a validation error. Change the price to `19.95` and save again. You return to the list with the updated price and a confirmation message.

The [edit template](packages/catalogue/templates/ProductFormPage.atom.html) connects the form to PHP. Here is the price field and submit button, with the other fields and styling omitted.

~~~html
<Form :model="$this->form" submit="form.submit(true)" csrf>
    <TextField name="price" label="Price (USD)" required errorRole="alert" />
    <Button type="submit">Save product</Button>
</Form>
~~~

- `:model` evaluates a PHP expression. The form reads values and errors from the page's form object.
- `csrf` includes the token the server checks on submission.
- `form.submit(true)` tells [Atom Page](https://github.com/atom-fm/page) to call the form's `#[PageAction]` method with a boolean argument. In the [Yii 2 form](yii2/src/Forms/ProductForm.php), Yii validates the fields and the method saves only when validation succeeds and `$commit` is true.

~~~mermaid
sequenceDiagram
    participant B as Browser
    participant A as Atom Client
    participant P as PHP page and form
    participant D as SQLite
    B->>A: Save product
    A->>P: POST fields, action and CSRF token
    P->>P: Check token, bind fields and validate
    alt Invalid price
        P-->>A: 422 with form HTML and errors
    else Valid price
        P->>D: Update product
        P-->>A: 303 redirect to /products
        A->>P: GET /products
        P-->>A: 200 with catalogue HTML
    end
    A->>B: MorphDOM updates the existing page
~~~

[Atom Client](https://github.com/atom-fm/client) handles the form submission and links marked `atom:navigate`. The server sends HTML. The client finds the matching `atom:update-root` in that HTML and uses [MorphDOM](https://github.com/patrick-steele-idem/morphdom) to update the changed elements. You can inspect the POST and redirect in your browser's Network panel or disable JavaScript and try the same form with full-page navigation.

## Related projects

- [Laravel Livewire](https://livewire.laravel.com/docs/4.x/morphing) explains how to apply server-rendered HTML while preserving existing DOM elements.
- [Symfony UX Live Components](https://symfony.com/bundles/ux-live-component/current/index.html) shows how PHP component actions and Twig templates work together in Symfony.
- [htmx](https://htmx.org/docs/) uses HTML attributes to request server-rendered content and choose where it goes.

These examples explore how much of the same UI and interaction code can travel between PHP frameworks. You can compare the [native Atom form](atom/app/Forms/ProductForm.php) with the [Yii 2 form](yii2/src/Forms/ProductForm.php) while keeping the template and database unchanged.

## Shared catalogue

The [PDO repository](packages/catalogue/src/Products.php), [product](packages/catalogue/src/Product.php), [prices](packages/catalogue/src/Price.php), [schema](packages/catalogue/schema.sql), [page templates](packages/catalogue/templates/) and [header](packages/catalogue/components/CatalogueHeader.atom.html) live in one local Composer package. Each framework provides its layout, routing, validation and actions.

Keep the repository layout intact when working from a checkout. Each CI download includes a copy of the shared catalogue package.

To export one app from a checkout, run `node tools/export.mjs yii2 dist/yii2` with Node.js 22, Git and Composer. Use a new output directory. The exporter copies tracked sources, bundles the package and adjusts the lockfile. CI installs and tests a separate copy before uploading the clean download.

The first catalogue request creates a local `storage/catalogue.sqlite` outside the public directory and inserts nine sample products. Changes persist across browser sessions and server restarts. Clearing all products leaves an empty catalogue. To start fresh, stop the server and move the file aside.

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
The runner starts temporary servers, uses isolated databases and exercises filtering, sorting, pagination, browser history, validation, navigation, nested actions, state restoration and MorphDOM.

See [LICENSE](LICENSE) and the [Yii application license](yii3/LICENSE-YII.md).
