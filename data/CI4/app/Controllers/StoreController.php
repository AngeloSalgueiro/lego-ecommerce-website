<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FavoriteModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class StoreController extends BaseController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private FavoriteModel $favoriteModel;

    public function __construct()
    {
        $this->productModel = model('ProductModel');
        $this->categoryModel = model('CategoryModel');
        $this->favoriteModel = model('FavoriteModel');
    }

    public function index()
    {
        helper('form');

        $request = service('request');

        $builder = $this->productModel;

        $searchContent = $this->request->getGet([
            'searchContent',
        ])['searchContent'];

        $categoryName = $this->request->getGet([
            'category',
        ]);

        if ($categoryName) {
            $category = $this->categoryModel->where('name', $categoryName)->first();
            if ($category) {
                $builder->where('category_id', $category['id']);
            }
        }

        $minPrice = filter_var(
            $this->request->getGet('min_price'),
            FILTER_VALIDATE_FLOAT
        );

        $maxPrice = filter_var(
            $this->request->getGet('max_price'),
            FILTER_VALIDATE_FLOAT
        );

        if ($minPrice !== false) {
            $builder->where('price >=', $minPrice);
        }

        if ($maxPrice !== false) {
            $builder->where('price <=', $maxPrice);
        }

        $sort = $request->getGet('sort');

        switch ($sort) {
            case 'name_asc':
                $builder->orderBy('name', 'ASC');
                break;
            case 'name_desc':
                $builder->orderBy('name', 'DESC');
                break;
            case 'price_asc':
                $builder->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('price', 'DESC');
                break;
            case 'rating_asc':
                $builder->orderBy('rating', 'ASC');
                break;
            case 'rating_desc':
                $builder->orderBy('rating', 'DESC');
                break;
        }


        $builder = $this->productModel
            ->select([
                    'products.*',
                    'categories.name as category_name',
                    'COUNT(reviews.rating) as count_rating',
                    'AVG(reviews.rating) as mean_rating'
                ])
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('reviews', 'reviews.product_id = products.id', 'left')
            ->groupBy('products.id');

        $searchContent = $request->getGet('searchContent');

        if ($searchContent) {
            $builder->groupStart()
                ->like('products.name', $searchContent)
                ->orLike('products.description', $searchContent)
                ->groupEnd();
        }

        $products = $builder->paginate(10);
        $pager = $builder->pager;

        $imageModel = model('ProductImageModel');
        foreach ($products as $product) {
            $product->images = $imageModel->findAllByProductId($product->id);
        }

        if (session()->get('isLoggedIn')) {

            $favorites = $this->favoriteModel
                ->where('user_id', $_SESSION['userId'])
                ->findAll();

            $favoriteIds = array_map(fn($f) => $f->productId, $favorites);

            foreach ($products as $product) {
                $product->favorite = in_array($product->id, $favoriteIds);
            }

        }

        $categories = $this->categoryModel->findAll();

        return view('layout', [
            'title' => 'Store',
            'header' => view('header'),
            'body' => view('store', [
                'products' => $products,
                'categories' => $categories,
                'pager' => $pager,
                'request' => $request,
            ]),
            'footer' => view('footer'),
        ]);
    }
}
