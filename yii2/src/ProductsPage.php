<?php

declare(strict_types=1);

namespace Catalogue;

use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\Uri;
use CatalogueData\Products;
use yii\web\BadRequestHttpException;
use yii\web\Response;

final class ProductsPage extends CataloguePage
{
    #[Uri("id")]
    public ?int $productId = null;

    public readonly ?object $deleteProduct;

    public function run(?int $id = null): string|Response
    {
        $this->products = new Products();
        if ($this->id === "delete") {
            $this->productId = $id ?? throw new BadRequestHttpException();
        }
        $this->deleteProduct = $this->productId === null ? null : $this->product($this->productId);
        $this->controller->view->title = "Product catalogue";
        return $this->respond("ProductsPage");
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $id = $this->productId ?? throw new BadRequestHttpException();
        $this->products->delete($id);
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
