<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FavoriteModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;

class FavoriteController extends BaseController
{

    private FavoriteModel $favoriteModel;
    private ProductModel $productModel;
    private ProductImageModel $productImageModel;

    public function __construct()
    {
        $this->favoriteModel = model('FavoriteModel');
        $this->productModel = model('ProductModel');
        $this->productImageModel = model('ProductImageModel');
    }
    public function index(): string
    {
        $session = session();
        $userID = $session->get('userId');

        $favorites = $this->favoriteModel->where('user_id', $userID)
            ->findAll();

        $productIds = array_map(fn($f) => $f->productId, $favorites);

        $pager = null;

        if (!empty($productIds)) {
            $builder = $this->productModel
                ->whereIn('id', $productIds);

            $products = $builder->paginate(10);
            $pager = $builder->pager;

            foreach ($products as $product) {
                $product->favorite = true;

                $product->images = $this->productImageModel
                    ->where('product_id', $product->id)
                    ->findAll();
            }
        } else {
            $products = [];
        }

        return view('layout', [
            'title' => 'Favorites',
            'header' => view('header'),
            'body' => view('favorite', ['products' => $products, 'pager' => $pager]),
            'footer' => view('footer'),
        ]);
    }

    public function toggle($slug)
    {
        $session = session();
        $userID = $session->get('userId');

        $product = $this->productModel->findBySlug($slug);

        if ($product == null) {
            return redirect()->to('/');
        }

        $productId = $product->id;

        $favorite = $this->favoriteModel
            ->where('product_id', $productId)
            ->where('user_id', $userID)
            ->first();

        if (!$favorite) {
            $this->favoriteModel->save([
                'user_id' => $userID,
                'product_id' => $productId,
            ]);
            return redirect()->back();
        } else {
            $this->favoriteModel->where('product_id', $productId)
                ->where('user_id', $userID)
                ->delete();
            return redirect()->back();
        }
    }
}
