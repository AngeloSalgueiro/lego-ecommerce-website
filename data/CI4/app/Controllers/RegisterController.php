<?php

namespace App\Controllers;

use App\Entities\User;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class RegisterController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = model("UserModel");
    }
    public function register(): RedirectResponse|string
    {
        helper('form');

        $data = $this->request->getPost([
            'first-name',
            'last-name',
            'email',
            'password',
            'confirm-password',
        ]);

        $rules = [
            'first-name' => 'required',
            'last-name' => 'required',
            'email' => 'valid_email|required',
            'password' => [
                'rules' => 'required|min_length[8]|max_length[64]|regex_match[(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W)]',
                'errors' => [
                    'regex_match' => 'Le mot de passe doit contenir au moins une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial.',
                ],
            ],
            'confirm-password' => 'matches[password]|required',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->index();
        }

        $user = new User();
        $user->firstName = $data['first-name'];
        $user->lastName = $data['last-name'];
        $user->email = $data['email'];
        $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
        if ($this->userModel->save($user)) {
            return redirect('login')->with('success', 'Inscription réussie !');
        } else {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'enregistrement.');
        }
    }

    public function index(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/account');
        }
        helper('form');

        return view('layout', [
            'title' => 'Register',
            'header' => '',
            'body' => view('register'),
            'footer' => '',
        ]);
    }
}
