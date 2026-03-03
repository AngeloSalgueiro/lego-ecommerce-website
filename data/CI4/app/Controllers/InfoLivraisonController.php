<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class InfoLivraisonController extends BaseController
{
    public function index()
    {
        return view('layout', [
            'title' => 'InfoLivraison',
            'header' => view('header'),
            'body' => view('infoLivraison'),
            'footer' => view('footer'),
        ]);
    }
}
