<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RetourProduitController extends BaseController
{
    public function index()
    {
        return view('layout', [
            'title' => 'RetourProduit',
            'header' => view('header'),
            'body' => view('retourProduit'),
            'footer' => view('footer'),
        ]);
    }
}
