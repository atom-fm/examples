<?php

declare(strict_types=1);

namespace Catalogue;

use Atom\Page\Uri;
use CatalogueData\Products;
use yii\web\BadRequestHttpException;
use yii\web\Response;

final class ProductFormPage extends CataloguePage
{
    #[Uri("id")]
    public ?int $productId = null;

    public readonly string $title;
    public readonly ProductForm $form;

    public function run(?int $id = null): string|Response
    {
        $this->products = new Products();
        if ($this->id === "edit") {
            $this->productId = $id ?? throw new BadRequestHttpException();
        }
        $product = $this->productId === null ? null : $this->product($this->productId);
        $this->title = $this->controller->view->title = $product === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($this->products, $product);
        return $this->respond("ProductFormPage");
    }
}
