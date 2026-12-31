# Atom View Engine and Components for PHP Frameworks

[![Browser tests](https://github.com/atom-fm/examples/actions/workflows/browser.yml/badge.svg)](https://github.com/atom-fm/examples/actions/workflows/browser.yml)

[Atom View](https://github.com/atom-fm/view) is a PHP template engine that turns HTML, PHP expressions and reusable components into server-rendered HTML. [Atom Components](https://github.com/atom-fm/components) provides buttons, cards, form fields and dialogs you can use alongside your own components.

You can use the same templates in **Yii 1, Yii 2, Yii 3, Symfony, Laravel and Slim**. Your framework handles HTTP requests, sessions and validation. For interactive pages, [Atom Pages](https://github.com/atom-fm/page) connects the template to PHP actions and [Atom Client](https://github.com/atom-fm/client) updates the browser with the HTML those actions produce.

[How templates work](#how-templates-work) | [Server rendering and MorphDOM](#server-rendering-and-morphdom) | [Choose a framework](#choose-a-framework) | [Run an example](#run-an-example)

## How templates work

An `.atom.html` file can contain ordinary HTML and component tags. In this [page template](packages/catalogue/templates/ProductsPage.atom.html), the header belongs to the application and the button comes from Atom Components.

~~~html
<CatalogueHeader :title="$this->pageTitle()" description="Tools and everyday supplies for the workshop.">
    <Button href="/products/new" atom:navigate variant="primary">Add product</Button>
</CatalogueHeader>
~~~

Atom View parses the template, looks up each component and renders it with the supplied values. The colon in `:title` tells the renderer to evaluate a PHP expression on the page. The `description` attribute passes a literal string.

The [header component](packages/catalogue/components/CatalogueHeader.atom.html) needs only a template. With the CSS classes omitted, it looks like this.

~~~html
<header>
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
    </div>
    <Slot />
</header>
~~~

`{{ $title }}` inserts escaped text. The built-in `<Slot />` renders whatever the caller placed between the header tags. Here it receives the button. The [edit page](packages/catalogue/templates/ProductFormPage.atom.html) uses the same header without passing any children, so the slot stays empty.

Use `@if` and `@foreach` for conditions and loops. For components that need PHP logic, pair a template with a class, as in [CatalogueLayout.php](laravel/app/Components/CatalogueLayout.php) and [CatalogueLayout.atom.html](laravel/app/Components/CatalogueLayout.atom.html).

## Server rendering and MorphDOM

Atom View renders PHP data and components into HTML. The browser can display that HTML as a complete page or use it to update part of the page already on screen.

![Atom View renders templates and components on the PHP server. Atom Client and MorphDOM use the returned HTML to update a region in the browser.](docs/images/atom-rendering.svg)

[Atom Client](https://github.com/atom-fm/client) handles interactions such as following a link or submitting a form. [MorphDOM](https://github.com/patrick-steele-idem/morphdom) compares the new HTML with the existing page and updates the elements that changed inside the matching `atom:update-root`. The same templates work with full-page navigation when JavaScript is disabled.

## Choose a framework

The seven runnable apps share one product catalogue so you can compare integrations side by side. Follow the same [form template](packages/catalogue/templates/ProductFormPage.atom.html) into the PHP page for your framework, or use native Atom as a reference.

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
Yii 2 uses [Asset Packagist](https://asset-packagist.org/) so Composer can install browser dependencies such as jQuery without a separate npm step.

```sh
composer install
composer demo
```

Open [the catalogue](http://127.0.0.1:8080/products).
Run one demo at a time on port 8080. Stop it with Ctrl+C.
The setup scripts create local configuration where needed and preserve existing keys.

## How form binding works

All seven apps use `#[FormModel]` from `Atom\Page`. The [shared list actions](packages/catalogue/src/BrowsesProducts.php) declare `$filters`. When you click **Apply**, Atom binds the submitted search and sort fields before calling `apply()`. The [product editor](yii2/src/Pages/ProductFormPage.php) declares `$form` and submits directly to `form.submit(true)`. Each app keeps its own validation rules.

## Where to find the code

Start in `app/` for Atom, Laravel and Slim or `src/` for Yii and Symfony.

| Directory | What to look for |
| --- | --- |
| `Pages/` | `ProductsPage` and `ProductFormPage` declare routes and initialize page data. |
| `Forms/` | `ProductForm` validates and saves edits. |
| `Models/` | Yii 1, Yii 3 and Symfony keep a separate `ProductInput` here. |
| `Components/` | `CatalogueLayout.php` and its matching template wrap the catalogue. |

The six adapters provide the same base class names. For example, Yii 2 uses `Atom\Yii2\Page` and `Atom\Yii2\Form`. Laravel uses `Atom\Laravel\Page` and `Atom\Laravel\Form`. In each app, `CataloguePage` extends the adapter's `Page` and shares the product repository with the list and editor. The framework-independent filters extend `Atom\Page\BoundForm`.

The catalogue pages use attributes from `Atom\Page`, including `#[PageRoute]` and `#[FromRoute]`. A page named `ProductsPage` renders [ProductsPage.atom.html](packages/catalogue/templates/ProductsPage.atom.html). The six adapters use the configured template directory. [Native Atom](atom/app/Pages/CataloguePage.php) applies the same naming rule in the base page because the templates live outside the app.

The shared templates use `$this->pageTitle()` for both the layout and the heading. In the six integrations, `#[PageRoute]` supplies the default title and a page can override it by setting a declared `$title` property during initialization. Native Atom reads the title from its catalogue base page. All seven apps call `$this->notFound()` when an edit or delete URL refers to a missing product.

## How the list follows the URL

Open [the second page sorted by price](http://127.0.0.1:8080/products?sort=price&page=2). Search for "steel" and click **Apply**. The list returns to page one and the URL becomes `/products?q=steel&sort=price`. Copy that URL into another tab or press Back to restore the previous view.

Each app discovers PHP pages with `#[PageRoute]` attributes. Compare [Atom](atom/app/Pages/ProductsPage.php) with [Yii 2](yii2/src/Pages/ProductsPage.php). Both use [BrowsesProducts](packages/catalogue/src/BrowsesProducts.php) to map `q`, `sort` and `page` to PHP properties with `#[Uri]`. Actions change those properties and Atom Client updates the address bar while MorphDOM updates the list. With JavaScript disabled, the server redirects to the updated URL.

[ProductList](packages/catalogue/src/ProductList.php) searches names and descriptions, sorts by newest, name or price, and shows six products per page. Existing databases keep their contents. Add more products if you have fewer than seven and want to try pagination.

## Shared catalogue

The [PDO repository](packages/catalogue/src/Products.php), [product](packages/catalogue/src/Product.php), [prices](packages/catalogue/src/Price.php), [schema](packages/catalogue/schema.sql), [page templates](packages/catalogue/templates/) and [header](packages/catalogue/components/CatalogueHeader.atom.html) live in one local Composer package. Each framework provides its layout, routing, validation and actions.

Keep the repository layout intact when working from a checkout. Each CI download includes a copy of the shared catalogue package.

To export one app from a checkout, run `node tools/export.mjs yii2 dist/yii2` with Node.js 22, Git and Composer. Use a new output directory. The exporter copies tracked sources, bundles the package and adjusts the lockfile. CI installs and tests a separate copy before uploading the clean download.

The first catalogue request creates a local `storage/catalogue.sqlite` outside the public directory and inserts nine sample products. Changes persist across browser sessions and server restarts. Clearing all products leaves an empty catalogue. To start fresh, stop the server and move the file aside.

Upgrading an existing example? Stop the server and move `catalogue/products.sqlite` to `storage/catalogue.sqlite` before the first request. Keep a backup and avoid overwriting an existing database.

Set `CATALOGUE_DATABASE` to an absolute SQLite file path before starting the server to use another database. The examples leave previous session data and the old Yii 3 and Symfony databases untouched. To reuse a compatible existing product table, point this variable at a copy of the old database. After upgrading Symfony from the Doctrine example, move any old generated containers out of `var/cache` before installing.

## HTTP benchmark

After installing all seven apps, run `node benchmarks/run.mjs` for the standard profile or `node benchmarks/run.mjs --profile=both` to compare standard and production caches. See the [methodology](benchmarks/README.md) and a [local comparison](benchmarks/comparison.md).

To measure native Atom's signed, encrypted and session-backed snapshots, run
`node benchmarks/view-state.mjs`. The [view state benchmark](benchmarks/README.md#view-state)
requires only the Atom example and the shared catalogue.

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

## Related projects

- [Laravel Livewire](https://livewire.laravel.com/docs/4.x/morphing) explains how to apply server-rendered HTML while preserving existing DOM elements.
- [Symfony UX Live Components](https://symfony.com/bundles/ux-live-component/current/index.html) shows how PHP component actions and Twig templates work together in Symfony.
- [htmx](https://htmx.org/docs/) uses HTML attributes to request server-rendered content and choose where it goes.

See [LICENSE](LICENSE) and the [Yii application license](yii3/LICENSE-YII.md).
