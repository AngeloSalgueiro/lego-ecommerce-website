<?php

namespace App\Controllers;

use App\Libraries\Handlers\StoreProductHandler;
use App\Libraries\Handlers\StoreProductImageHandler;
use App\Libraries\Handlers\UpdateProductHandler;
use App\Libraries\Handlers\UpdateProductImageHandler;
use App\Libraries\ProductFactory;
use App\Models\AdminModel;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class AdminController extends BaseController
{
    private AdminModel $adminModel;
    private CategoryModel $categoryModel;
    private ProductModel $productModel;
    private ProductImageModel $productImageModel;

    public function __construct()
    {
        helper('form');
        $this->adminModel = new AdminModel();
        $this->categoryModel = new CategoryModel();
        $this->productModel = new ProductModel();
        $this->productImageModel = new ProductImageModel();
    }

    public function index(): string
    {
        return view('/admin/layout', [
            'title' => 'Dashboard',
            'body' => view('/admin/index'),
        ]);
    }

    public function getLogin(): string
    {
        return view('/admin/layout', [
            'title' => 'Login',
            'body' => view('/admin/login'),
        ]);
    }

    public function postLogin(): RedirectResponse
    {
        $data = $this->request->getPost();
        $admin = $this->adminModel->findByUsername($data['username']);

        if (!$admin || !password_verify($data['password'], $admin->password)) {
            return redirect()->back()->withInput();
        }

        $session = session();
        $session->regenerate(false);
        $session->set('admin', $admin->id);

        return redirect()->to('/admin');
    }

    public function products(): string
    {
        $products = $this
            ->productModel
            ->select('products.*, categories.name as category_name, admins.username as created_by')
            ->join('categories', 'categories.id = products.category_id')
            ->join('admins', 'admins.id = products.created_by')
            ->withDeleted();

        return view('/admin/layout', [
            'title' => 'Products Dashboard',
            'body' => view('/admin/products/index', [
                'products' => $products->paginate(10),
                'pager' => $products->pager,
            ]),
        ]);
    }

    public function createProduct(): string
    {
        $categories = $this->categoryModel->findAll();
        $discountTypes = model('DiscountTypeModel')->findAll();

        return view('/admin/layout', [
            'title' => 'Create Product',
            'body' => view('/admin/products/create', [
                'categories' => $categories,
                'discountTypes' => $discountTypes,
            ]),
        ]);
    }

    public function storeProduct(): RedirectResponse
    {
        $data = $this->request->getPost();

        if ($data['discount_id'] === '') {
            $data['discount_id'] = null;
        }

        $data['image'] = $this->request->getFile('image');

        $storeProductHandler = new StoreProductHandler(new ProductFactory(), new ProductModel());
        $storeProductImageHandler = new StoreProductImageHandler(new ProductImageModel());

        $storeProductHandler->setNext($storeProductImageHandler);
        return $storeProductHandler->handle($data);
    }

    public function editProduct(string $id): string
    {
        $product = $this->productModel->find($id);
        $images = $this->productImageModel->findAllByProductId($product->id);
        $categories = $this->categoryModel->findAll();
        $discountTypes = model('DiscountTypeModel')->findAll();

        return view('/admin/layout', [
            'title' => 'Edit Products',
            'body' => view('/admin/products/edit', [
                'product' => $product,
                'images' => $images,
                'categories' => $categories,
                'discountTypes' => $discountTypes,
            ]),
        ]);
    }

    public function updateProduct(string $id): RedirectResponse
    {
        $data = $this->request->getPost();

        if ($data['discount_id'] === '') {
            $data['discount_id'] = null;
        }

        $data['id'] = $id;
        $data['image'] = $this->request->getFile('image');

        $updateProductHandler = new UpdateProductHandler(new ProductFactory(), new ProductModel());
        $updateProductImageHandler = new UpdateProductImageHandler(new ProductImageModel());

        $updateProductHandler->setNext($updateProductImageHandler);
        return $updateProductHandler->handle($data);
    }

    public function deleteProduct(string $id): RedirectResponse
    {
        $this->productModel->delete($id);
        return redirect()->to('/admin/products');
    }

    public function restoreProduct(string $id): RedirectResponse
    {
        $this->productModel->update($id, ['deleted_at' => null]);
        return redirect()->to('/admin/products');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
