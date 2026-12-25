<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Helpers\custom_helper;

class UserFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    if (session('hak_akses') !== 'Admin') {
            return redirect()->to(site_url('/home'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
