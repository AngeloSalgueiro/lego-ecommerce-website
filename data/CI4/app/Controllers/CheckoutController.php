<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\OrderModel;
use App\Models\SubOrderModel;
use CodeIgniter\HTTP\ResponseInterface;

class CheckoutController extends BaseController
{
    private UserModel $userModel;
    private CartModel $cartModel;
    private ProductModel $productModel;
    private ProductImageModel $productImageModel;
    private OrderModel $orderModel;
    private SubOrderModel $subOrderModel;

    public function __construct()
    {
        $this->cartModel = model('CartModel');
        $this->userModel = model('UserModel');
        $this->productModel = model('ProductModel');
        $this->productImageModel = model('ProductImageModel');
        $this->orderModel = model('OrderModel');
        $this->subOrderModel = model('SubOrderModel');
    }

    public function index()
    {
        $session = session();
        $userID = $session->get('userId');

        $user = $this->userModel->find($userID);
        $carts = $this->cartModel->where('user_id', $userID)->findAll();

        if (empty($carts)) {
            return redirect()->to('/cart');
        }

        $productIds = array_column($carts, 'productId');
        $productsFromDb = $this->productModel
            ->whereIn('id', $productIds)
            ->where('stock >', 0)
            ->findAll();

        $productsById = [];
        foreach ($productsFromDb as $product) {
            $productsById[$product->id] = $product;
        }

        $products = [];
        foreach ($carts as $cart) {
            if (isset($productsById[$cart->productId])) {
                $product = $productsById[$cart->productId];
                if ($product->stock < $cart->quantity) {
                    $product->qty = $product->stock;
                } else {
                    $product->qty = $cart->quantity;
                }
                $products[] = $product;
            }
        }

        // If all products are out of stock, redirect to cart
        if (empty($products)) {
            return redirect()->to('/cart')->with('warning', 'All products in your cart are out of stock.');
        }

        $images = $this->productImageModel
            ->whereIn('product_id', $productIds)
            ->findAll();

        $imagesByProduct = [];
        foreach ($images as $image) {
            $imagesByProduct[$image->product_id][] = $image;
        }

        foreach ($products as $product) {
            $product->images = $imagesByProduct[$product->id] ?? [];
        }

        $total = $this->calculateTotal($products);

        // Store products and total in session for later use
        $session->set('checkout_products', $products);
        $session->set('checkout_total', $total);

        return view('layout', [
            'title' => 'Checkout',
            'header' => view('header'),
            'body' => view('checkout/information', ['user' => $user, 'products' => $products, 'total' => $total]),
            'footer' => view('footer'),
        ]);
    }

    public function storeInformation()
    {
        $rules = [
            'country' => 'required|string|max_length[255]',
            'city' => 'required|string|max_length[255]',
            'address' => 'required|string|max_length[100]',
            'zipcode' => 'required|string|exact_length[5]|regex_match[/^[0-9]{5}$/]',
            'telephone' => 'permit_empty|string|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $session = session();
        $userID = $session->get('userId');

        // Store billing information in session
        $session->set('billing_info', [
            'country' => $this->request->getPost('country'),
            'city' => $this->request->getPost('city'),
            'address' => $this->request->getPost('address'),
            'zipcode' => $this->request->getPost('zipcode'),
            'telephone' => $this->request->getPost('telephone'),
        ]);

        // Get products and total from session
        $products = $session->get('checkout_products');
        $total = $session->get('checkout_total');
        $user = $this->userModel->find($userID);

        return view('layout', [
            'title' => 'Payment',
            'header' => view('header'),
            'body' => view('checkout/payment', ['user' => $user, 'products' => $products, 'total' => $total]),
            'footer' => view('footer'),
        ]);
    }

    public function storePayment()
    {
        $rules = [
            'card-number' => 'required|string|regex_match[/^[0-9 ]{16,19}$/]',
            'expiry-month' => 'required|integer|min_length[1]|max_length[2]|greater_than_equal_to[1]|less_than_equal_to[12]',
            'expiry-year' => 'required|integer|min_length[4]|max_length[4]',
            'cve' => 'required|integer|exact_length[3]|regex_match[/^[0-9]{3}$/]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $session = session();
        $userID = $session->get('userId');

        // Get all necessary data from session
        $billingInfo = $session->get('billing_info');
        $products = $session->get('checkout_products');
        $total = $session->get('checkout_total');

        // Update user with billing information and payment if checkbox is checked
        $user = $this->userModel->find($userID);
        $user->country = $billingInfo['country'];
        $user->city = $billingInfo['city'];
        $user->address = $billingInfo['address'];
        $user->zipCode = $billingInfo['zipcode'];
        $user->phone_number = $billingInfo['telephone'];

        // Update user payment information if checkbox is checked
        if ($this->request->getPost('save') != null) {
            $user->cardNumber = str_replace(' ', '', $this->request->getPost('card-number'));
            $user->cardExpiryMonth = $this->request->getPost('expiry-month');
            $user->cardExpiryYear = $this->request->getPost('expiry-year');
        }

        $this->userModel->save($user);

        // Create order
        $orderData = [
            'user_id' => $userID,
        ];

        $orderId = $this->orderModel->insert($orderData);

        // Create order items
        foreach ($products as $product) {
            $unitPrice = ($product->discount_id && $product->discount_value != 0.0)
                ? $product->getFinalPrice()
                : $product->price;

            $subOrderData = [
                'order_id' => $orderId,
                'product_id' => $product->id,
                'quantity' => $product->qty,
            ];

            $this->subOrderModel->insert($subOrderData);

            // Decrement product stock for this specific product
            $currentStock = $product->stock - $product->qty;
            $this->productModel->update($product->id, ['stock' => max(0, $currentStock)]);
        }

        // Clear cart
        $this->cartModel->where('user_id', $userID)->delete();

        // Clear session checkout data
        $session->remove(['checkout_products', 'checkout_total', 'billing_info']);

        return redirect()->to('/checkout/confirmation');
    }

    public function confirmation()
    {
        $session = session();
        $userID = $session->get('userId');

        // Get the last order for this user
        $order = $this->orderModel
            ->where('user_id', $userID)
            ->orderBy('created_at', 'DESC')
            ->first();

        if (!$order) {
            return redirect()->to('/cart');
        }

        // Get order items
        $subOrders = $this->subOrderModel
            ->where('order_id', $order->id)
            ->findAll();

        // Get product details for each order item
        $products = [];
        foreach ($subOrders as $subOrder) {
            $product = $this->productModel->find($subOrder->product_id);
            if ($product) {
                $images = $this->productImageModel
                    ->where('product_id', $product->id)
                    ->findAll();
                $product->images = $images;
                $product->qty = $subOrder->quantity;
                $products[] = $product;
            }
        }

        return view('layout', [
            'title' => 'Confirmation',
            'header' => view('header'),
            'body' => view('checkout/validation', [
                'products' => $products,
                'total' => $order->total,
                'order' => $order,
            ]),
            'footer' => view('footer'),
        ]);
    }

    private function calculateTotal($products)
    {
        $total = 0;
        foreach ($products as $product) {
            $unitPrice = ($product->discount_id && $product->discount_value != 0.0)
                ? $product->getFinalPrice()
                : $product->price;

            $total += $unitPrice * $product->qty;
        }
        return $total;
    }
}
