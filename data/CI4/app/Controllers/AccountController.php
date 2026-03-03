<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DataException;
use CodeIgniter\HTTP\RedirectResponse;
use App\Models\UserModel;

class AccountController extends BaseController
{
    private UserModel $userModel;

    public function __construct(){
        $this->userModel = model("UserModel");
    }

    public function index()
    {
        $session = session();

        $userData = $this->userModel->find($session->get('userId'));

        if (!$userData) {
            return redirect()->to('/account');
        }

        return view('layout', [
            'title' => 'Account',
            'header' => view('header'),
            'body' => view('account', ['user' => $userData]),
            'footer' => view('footer'),
        ]);
    }

    public function edit()
    {
        $session = session();

        $userData = $this->userModel->find($session->get('userId'));

        return view('layout', [
            'title' => 'Edit',
            'header' => view('header'),
            'body' => view('editAccount', ['user' => $userData]),
            'footer' => view('footer'),
        ]);
    }

    public function update(): RedirectResponse|string
    {
        helper('form');

        $session = session();
        $userId = $session->get('userId');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $data = $this->request->getPost([
            'first-name',
            'last-name',
            'email',
            'phone_number',
            'country',
            'address',
            'zipcode',
            'city',
            'card-number',
            'expiry-month',
            'expiry-year',
        ]);

        $user = $this->userModel->find($userId);
        $user->firstName = $data['first-name'];
        $user->lastName = $data['last-name'];
        $user->email = $data['email'];
        $user->phone_number = $data['phone_number'];
        $user->address = $data['address'];
        $user->zipCode = $data['zipcode'];
        $user->city = $data['city'];
        $user->country = $data['country'];
        $user->cardNumber = str_replace(' ', '', $data['card-number']);
        $user->cardExpiryMonth = $data['expiry-month'];
        $user->cardExpiryYear = $data['expiry-year'];

        try {
            if ($this->userModel->save($user)) {
                return redirect()->to('/account');
            } else {
                return redirect()->back()->withInput();
            }
        } catch (DataException $e) {
            return redirect()->to('/account');
        }
    }

    public function editPassword()
    {
        $session = session();

        $userData = $this->userModel->find($session->get('userId'));

        return view('layout', [
            'title' => 'Edit',
            'header' => view('header'),
            'body' => view('editPassword', ['user' => $userData]),
            'footer' => view('footer'),
        ]);
    }

    public function updatePassword(): RedirectResponse|string
    {
        helper('form');

        $session = session();
        $userId = $session->get('userId');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $data = $this->request->getPost([
            'password',
            'new-password',
            'confirm-password',
        ]);

        $user = $this->userModel->find($userId);

        if ($user && password_verify($data['password'], $user->password) && $data['new-password'] == $data['confirm-password']) {
            $user->password = password_hash($data['new-password'], PASSWORD_DEFAULT);

            try {
                if ($this->userModel->save($user)) {
                    return redirect()->to('/account/edit');
                } else {
                    return redirect()->back()->withInput();
                }
            } catch (DataException $e) {
                return redirect()->to('/account/edit');
            }
        }

        dd(password_verify($data['password'], $user->password));
        return redirect()->back()->with('error', 'Identifiants invalides');
    }

    public function delete(string $id): RedirectResponse
    {
        $session = session();
        $user = $this->userModel->find($id);

        // Anonimisation
        if ($user && $user->id == $session->get('userId')) {
            $user->first_name = 'John';
            $user->last_name = 'Does';
            $user->email = 'anonyme-' . time() . '@deleted.local';
            $user->phone_number = null;
            $user->address = null;
            $user->zip_code = null;
            $user->city = null;
            $user->country = null;
            $user->card_number = null;
            $user->card_expiry_month = null;
            $user->card_expiry_year = null;
            $user->password = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

            $this->userModel->save($user);
        }

        $session->destroy();
        $this->userModel->delete($id);
        return redirect()->to('/');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();

        return redirect()->to('/');
    }
}
