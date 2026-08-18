<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (! session()->get('loggedIn')) {
            return redirect()->to('/login');
        }

        return match (session()->get('role')) {
            'company' => redirect()->to('/company/dashboard'),
            'admin'   => redirect()->to('/admin/dashboard'),
            default   => redirect()->to('/student/dashboard'),
        };
    }
}