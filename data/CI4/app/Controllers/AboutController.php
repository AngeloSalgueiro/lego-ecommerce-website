<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AboutController extends BaseController
{
    public function index()
    {
        return view('layout', [
            'title' => 'About',
            'header' => view('header'),
            'body' => view('about'),
            'footer' => view('footer'),
        ]);
    }
}
