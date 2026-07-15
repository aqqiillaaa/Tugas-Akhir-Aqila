<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

/**
 * RoleFilter — periksa role pengguna yang sedang login.
 * Penggunaan di Routes.php:
 *   $routes->group('admin', ['filter' => 'role:admin'], function($routes) { ... });
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $sessionRole = session()->get('role');

        if (empty($arguments) || ! in_array($sessionRole, $arguments)) {
            // Arahkan ke dashboard sesuai role aktif
            $redirectMap = [
                'admin'   => '/admin/dashboard',
                'pelapor' => '/pelapor/dashboard',
                'teknisi' => '/teknisi/dashboard',
            ];
            $target = $redirectMap[$sessionRole] ?? '/login';

            return redirect()->to($target)
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak diperlukan
    }
}
