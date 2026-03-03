<?php

namespace App\Libraries\Handlers;

use App\Libraries\ProductFactory;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class UpdateProductHandler extends AbstractHandler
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
        $success = $this->productModel->update($data['id'], $data);

        if (!$success) {
            return redirect()->back()->withInput();
        }

        return parent::handle($data);
    }
}
