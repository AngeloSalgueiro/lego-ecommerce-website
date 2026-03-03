<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ContactController extends BaseController
{
    public function index()
    {
        return view('layout', [
            'title' => 'Contact',
            'header' => view('header'),
            'body' => view('contact'),
            'footer' => view('footer'),
        ]);
    }
}
