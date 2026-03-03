<?php

namespace App\Libraries\Handlers;

use App\Models\ProductImageModel;
use CodeIgniter\HTTP\RedirectResponse;

class UpdateProductImageHandler extends AbstractHandler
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
            return redirect()->to('/admin/products');
        }

        $images = $this->productImageModel->findAllByProductId($data['id']);
        unlink($images[0]->path);

        $name = $image->getRandomName();
        $image->move('uploads', $name);

        $success = $this->productImageModel->update(
            $images[0]->id,
            [
                'path'       => 'uploads/' . $name,
                'position'   => 0,
                'product_id' => $data['id'],
            ],
        );

        if (!$success) {
            return redirect()->back()->withInput();
        }

        return redirect()->to('/admin/products');
    }
}
