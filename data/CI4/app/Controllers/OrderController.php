<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\SubOrderModel;
use CodeIgniter\HTTP\ResponseInterface;

class OrderController extends BaseController
{

    private OrderModel $orderModel;
    private SubOrderModel $subOrderModel;
    private ProductModel $productModel;
    private ProductImageModel $productImageModel;

    public function __construct()
    {
        $this->orderModel = model('OrderModel');
        $this->subOrderModel = model('SubOrderModel');
        $this->productModel = model('ProductModel');
        $this->productImageModel = model('ProductImageModel');
    }

    public function index()
    {
        $session = session();
        $userID = $session->get('userId');

        $builder = $this->orderModel
            ->select('orders.*, COUNT(sub_orders.id) as suborder_count')
            ->join('sub_orders', 'sub_orders.order_id = orders.id', 'left')
            ->where('orders.user_id', $userID)
            ->groupBy('orders.id');

        $orders = $builder->paginate(6);
        $pager = $builder->pager;

        return view('layout', [
            'title' => 'Orders',
            'header' => view('header'),
            'body' => view('orders', ['orders' => $orders, 'pager' => $pager]),
            'footer' => view('footer'),
        ]);
    }

    public function suborder($id)
    {
        $session = session();
        $userID = $session->get('userId');

        $order = $this->orderModel
            ->where('orders.user_id', $userID)
            ->where('id', $id)
            ->first();

        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $suborders = $this->subOrderModel
            ->where('order_id', $id)
            ->findAll();

        $productIds = array_map(fn($suborder) => $suborder->productId, $suborders);

        $products = [];
        $pager = null;

        if (!empty($productIds)) {
            $productModel = model('ProductModel');
            $productImageModel = model('ProductImageModel');

            $perPage = 5; 
            $page = $this->request->getVar('page') ?? 1;

            $products = $productModel
                ->whereIn('id', $productIds)
                ->paginate($perPage, 'group1', $page);


            foreach ($products as $product) {
                $productImages = $productImageModel
                    ->where('product_id', $product->id)
                    ->orderBy('position', 'ASC')
                    ->findAll();

                $product->images = $productImages; 
            }

            $pager = $productModel->pager;
        }

        return view('layout', [
            'title' => 'Orders',
            'header' => view('header'),
            'body' => view('suborders', ['products' => $products, 'pager' => $pager]),
            'footer' => view('footer'),
        ]);
    }

}
