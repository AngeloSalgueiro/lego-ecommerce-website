<?php

namespace App\Libraries\Handlers;

use App\Models\ProductImageModel;
use CodeIgniter\HTTP\RedirectResponse;

class StoreProductImageHandler extends AbstractHandler
{
    private ProductImageModel $productImageModel;

    public function __construct(ProductImageModel $productImageModel)
    {
        $this->productImageModel = $productImageModel;
    }

    public function handle(array $data): RedirectResponse
    {
        $image = $data['image'];

        if (!$image || !$image->isValid() || $image->hasMoved()) {
            return redirect()->back()->withInput();
        }

        $name = $image->getRandomName();
        $image->move('uploads', $name);

        $success = $this->productImageModel->insert([
            'path'       => 'uploads/' . $name,
            'position'   => 0,
            'product_id' => $data['id'],
        ]);

        if (!$success) {
            return redirect()->back()->withInput();
        }

        return redirect()->to('/admin/products');
    }
}
