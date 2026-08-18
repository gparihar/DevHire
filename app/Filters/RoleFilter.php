<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('loggedIn')) {
            return redirect()->to('/login');
        }

        if (! empty($arguments) && ! in_array(session()->get('role'), $arguments, true)) {
            return redirect()->to('/dashboard')->with('error', 'You are not allowed to access that page.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
