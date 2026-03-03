<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
class HomeController extends BaseController
{
    private ProductModel $productModel;
    public function __construct()
    {
        $this->productModel = model('ProductModel');
    }

    public function index(): string
    {
        $products = $this
            ->productModel
            ->limit(10)
            ->getProducts(10);

        $productscity = $this
            ->productModel
            ->limit(5)
            ->findByCategory(17);

        $productsespace = $this
            ->productModel
            ->limit(5)
            ->findByCategory(19);

        $productsninjago = $this
            ->productModel
            ->limit(5)
            ->findByCategory(29);

        $productsdisney = $this
            ->productModel
            ->limit(5)
            ->findByCategory(6);

        $productsfriends = $this
            ->productModel
            ->limit(5)
            ->findByCategory(22);

        return view('layout', [
            'title' => 'Home',
            'header' => view('header'),
            'body' => view('home', ['products' => $products, 'productscity' => $productscity, 'productsespace' => $productsespace, 'productsninjago' => $productsninjago, 'productsdisney' => $productsdisney, 'productsfriends' => $productsfriends]),
            'footer' => view('footer'),
        ]);
    }
}
