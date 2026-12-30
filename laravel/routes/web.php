<?php

declare(strict_types=1);

use App\Pages\NotesPage;
use App\Pages\ProductFormPage;
use App\Pages\ProductsPage;
use Atom\Laravel\AtomAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use CatalogueData\Products;

AtomAssets::routes();
view()->addNamespace("catalogue", \CatalogueData\Catalogue::TEMPLATES);

if (getenv("ATOM_BROWSER_TESTS") === "1" && PHP_SAPI === "cli-server") {
    require_once dirname(__DIR__) . "/tests/state/Laravel.php";
    Route::match(["GET", "POST"], "/browser-state", static fn () => new \BrowserTests\Laravel\StatePage());
}

Route::match(["GET", "POST"], "/", static fn (Request $request) => new NotesPage($request))->name("notes");
Route::get("/archive", static fn (Request $request) => new NotesPage($request, archive: true))->name("archive");

Route::prefix("products")->group(static function (): void {
    Route::get("/", static fn (Products $products) => new ProductsPage($products));
    Route::match(["GET", "POST"], "/new", static fn (Products $products) => new ProductFormPage($products));
    Route::match(["GET", "POST"], "/{id}/{operation}", static function (Products $store, int $id, string $operation) {
        $product = $store->find($id) ?? abort(404);
        return $operation === "edit" ? new ProductFormPage($store, $product) : new ProductsPage($store, $product);
    })->whereNumber("id")->whereIn("operation", ["edit", "delete"]);
});
