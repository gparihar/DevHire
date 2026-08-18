<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        if (session()->get('loggedIn')) {
            return match (session()->get('role')) {
                'company' => redirect()->to('/company/dashboard'),
                'admin'   => redirect()->to('/admin/dashboard'),
                default   => redirect()->to('/student/dashboard'),
            };
        }

        return view('auth/register', [
            'validation' => session()->getFlashdata('validation'),
        ]);
    }

    public function registerPost()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $user = new UserModel();

        $user->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'student'
        ]);

        return redirect()->to('/login')->with('success', 'Account created successfully. Please login.');
    }

    public function login()
    {
        if (session()->get('loggedIn')) {
            return match (session()->get('role')) {
                'company' => redirect()->to('/company/dashboard'),
                'admin'   => redirect()->to('/admin/dashboard'),
                default   => redirect()->to('/student/dashboard'),
            };
        }

        return view('auth/login');
    }

    public function loginPost()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {

            session()->set([
                'id'       => $user['id'],
                'name'     => $user['name'],
                'email'    => $user['email'],
                'role'     => $user['role'],
                'loggedIn' => true
            ]);

            return match (session()->get('role')) {
                'company' => redirect()->to('/company/dashboard'),
                'admin'   => redirect()->to('/admin/dashboard'),
                default   => redirect()->to('/student/dashboard'),
            };
        }

        return redirect()->back()->with('error', 'Invalid Email or Password');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}