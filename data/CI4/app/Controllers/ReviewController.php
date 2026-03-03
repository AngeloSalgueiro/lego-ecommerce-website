<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ReviewModel;
use CodeIgniter\HTTP\ResponseInterface;

class ReviewController extends BaseController
{

    private ReviewModel $reviewModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->reviewModel = new ReviewModel();
    }

    public function createReview($slug)
    {
        $product = $this->productModel->findBySlug($slug);

        return view('layout', [
            'title' => 'Review',
            'header' => view('header'),
            'body' => view('review', ['product' => $product]),
            'footer' => view('footer'),
        ]);
    }

    public function storeReview($slug)
    {
        $data = $this->request->getPost([
            'message',
            'rating',
        ]);

        $session = session();
        $userID = $session->get('userId');

        $productModel = model('ProductModel');
        $product = $productModel->findBySlug($slug);

        if ($product == null) {
            return redirect()->to('/product' . '/' . $slug);
        }

        $productId = $product->id;

        $reviewModel = model('ReviewModel');

        $review = $reviewModel
            ->where('product_id', $productId)
            ->where('user_id', $userID)
            ->first();

        if (!$review) {
            $reviewModel->save([
                'user_id' => $userID,
                'product_id' => $productId,
                'message' => $data['message'],
                'rating' => $data['rating'],
            ]);
            return redirect()->to('/product' . '/' . $slug . "/#review");
        }

        return redirect()->to('/product' . '/' . $slug . "/#review");
    }
}
