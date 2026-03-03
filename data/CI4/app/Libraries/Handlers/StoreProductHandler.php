<?php

namespace App\Libraries\Handlers;

use App\Libraries\ProductFactory;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class StoreProductHandler extends AbstractHandler
{
    private ProductFactory $productFactory;
    private ProductModel   $productModel;

    public function __construct(ProductFactory $productFactory, ProductModel $productModel)
    {
        $this->productFactory = $productFactory;
        $this->productModel   = $productModel;
    }

    public function handle(array $data): RedirectResponse
    {
        $product = $this->productFactory->create($data);
        $id      = $this->productModel->insert($product);

        if (!$id) {
            return redirect()->back()->withInput();
        }

        $data['id'] = $id;
        return parent::handle($data);
    }
}
