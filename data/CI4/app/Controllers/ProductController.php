<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ReviewModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    private ProductModel $productModel;
    private ProductImageModel $productImageModel;

    private ReviewModel $reviewModel;
    public function __construct(){
        $this->productImageModel = model('ProductImageModel');
        $this->productModel = model('ProductModel');
        $this->reviewModel = model('ReviewModel');
    }

    public function index($slug)
    {
        $product = $this->productModel->findBySlug($slug);

        if ($product === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        
        $product->images = $this->productImageModel->findAllByProductId($product->id);

        foreach ($product->images as $image) {
            if (!isset($image->url) && isset($image->path)) {
                $image->url = $image->path;
            }
        }

        $products = $this->productModel->getProducts(4);

        $reviews = $this->reviewModel
            ->select('
            reviews.*,
            users.first_name,
            users.last_name')
            ->join('users', 'users.id = reviews.user_id')
            ->where('reviews.product_id', $product->id)
            ->findAll();

        assert($product != null);
        
        return view('layout', [
            'title' => 'Product',
            'header' => view('header'),
            'body' => view('product', ['product' => $product, 'products' => $products, 'reviews' => $reviews]),
            'footer' => view('footer'),
        ]);
    }
}
