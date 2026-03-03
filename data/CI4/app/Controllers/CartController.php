<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\CartModel;
use App\Models\ProductImageModel;
use CodeIgniter\HTTP\ResponseInterface;

class CartController extends BaseController
{
    private CartModel $cartModel;
    private ProductModel $productModel;
    private ProductImageModel $productImageModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = model('UserModel');
        $this->cartModel = model('CartModel');
        $this->productModel = model('ProductModel');
        $this->productImageModel = model('ProductImageModel');
    }

    public function index()
    {
        $session = session();
        $userID = $session->get('userId');
        $user = $this->userModel->where('id', $userID)->find();

        $perPage = 5;

        $carts = $this->cartModel
            ->where('user_id', $userID)
            ->paginate($perPage);

        $pager = $this->productModel->pager;

        $products = [];

        foreach ($carts as $cart){
            $product = $this->productModel
                ->where('id', $cart->productId)
                ->first();
            if ($product){                            
                $product->qty = $cart->quantity;
                $products[] = $product;
            }
        }

        $productIds = array_column($products, 'id');

        $images = [];

        if (!empty($productIds)) {
            $images = $this->productImageModel
                ->whereIn('product_id', $productIds)
                ->findAll();
        }


        $imagesByProduct = [];

        foreach ($images as $image) {
            $imagesByProduct[$image->product_id][] = $image;
        }


        foreach ($products as $product) {
            $product->images = $imagesByProduct[$product->id] ?? [];
        }

        return view('layout', [
            'title' => 'Cart',
            'header' => view('header'),
            'body' => view('cart', [
                'products' => $products,
                'user' => $user,
                'pager' => $pager
            ]),
            'footer' => view('footer'),
        ]);
    }

    public function add($slug)
    {
        $session = session();
        $userID = $session->get('userId');

        $product = $this->productModel->findBySlug($slug);

        if ($product == null) {
            return redirect()->to('/');
        }

        $productId = $product->id;

        $cart = $this->cartModel
            ->where('product_id', $productId)
            ->where('user_id', $userID)
            ->first();

        if (!$cart) {
            $this->cartModel->save([
                'user_id' => $userID,
                'product_id' => $productId,
                'quantity' => 1,
            ]);
            return redirect()->to('/cart');
        }

        return redirect()->to('/cart');
    }

    public function delete($slug)
    {
        $session = session();
        $userID = $session->get('userId');

        $product = $this->productModel->findBySlug($slug);

        if ($product == null) {
            return redirect()->to('/');
        }

        $productId = $product->id;

        $cart = $this->cartModel
            ->where('product_id', $productId)
            ->where('user_id', $userID)
            ->first();

        if ($cart) {
            $this->cartModel->where('product_id', $productId)
                ->where('user_id', $userID)
                ->delete();
            return redirect()->to(uri: '/cart');
        }
        return redirect()->to(uri: '/cart');
    }

    public function update($slug)
    {
        $session = session();
        $userID = $session->get('userId');

        $product = $this->productModel->findBySlug($slug);

        if ($product == null || !isset($_POST['quantity'])) {
            return redirect()->to('/');
        }

        $qty = $_POST['quantity'];
        $productId = $product->id;

        $cart = $this->cartModel
            ->where('product_id', $productId)
            ->where('user_id', $userID)
            ->first();

        if ($cart && $qty <= $product->stock) {
            $this->cartModel->set('quantity', (int) trim($qty))
                ->where('product_id', $productId)
                ->where('user_id', $userID)
                ->update();
            return redirect()->to(uri: '/cart');
        }
        return redirect()->to(uri: '/cart');
    }

    public function clear()
    {
        $session = session();
        $userID = $session->get('userId');

        $cart = $this->cartModel
            ->where('user_id', $userID);

        if ($cart) {
            $this->cartModel
                ->where('user_id', $userID)
                ->delete();

            $cart = $this->cartModel
                ->where('user_id', $userID);
            

            return redirect()->to(uri: '/cart');
        }

        return redirect()->to(uri: '/cart');
    }
}