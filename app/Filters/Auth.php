<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Allow guest access for password reset flow
        $uri = $request->getUri()->getPath();
        if (in_array($uri, ['/forgot-password', '/reset-password'], true) || str_starts_with($uri, '/reset-password')) {
            return;
        }

        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must login first');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}