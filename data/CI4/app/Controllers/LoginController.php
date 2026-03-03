<?php

namespace App\Controllers;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
class LoginController extends BaseController
{
    private UserModel $userModel;

    public function __construct(){
        $this->userModel = model("UserModel");
    }

    public function index(): string|RedirectResponse
    {   
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/account');
        }
        helper('form');

        return view('layout', [
            'title' => 'Login',
            'header' => '',
            'body' => view('login'),
            'footer' => '',
        ]);
    }

    public function login(): \CodeIgniter\HTTP\RedirectResponse|string
    {
        helper('form');

        $data = $this->request->getPost([
            'email',
            'password',
        ]);

        $rules = [
            'email' => 'valid_email|required',
            'password' => 'min_length[8]|max_length[64]|regex_match[(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W)]|required',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->index();
        }

        assert($this->validateData($data, $rules));

        
        $user = $this->userModel->where('email', $data['email'])->first();

        if ($user && password_verify($data['password'], $user->password)){
            session()->regenerate();

            session()->set([
                'userId' => $user->id,
                'isLoggedIn' => true,
            ]);
            return redirect()->to('/account');
        }
        return redirect()->back()->with('error','Identifiants invalides');
    }
}
