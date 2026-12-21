<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filtro que controla el acceso a las rutas según el rol del usuario.
 * Ejemplo en Routes.php: ['filter' => 'role:admin,investigacion']
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $rolesPermitidos = null)
    {
        // 1. Verificar si el usuario inició sesión
        if (! session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Debes iniciar sesión para acceder.');
        }

        // 2. Obtener el rol guardado en la sesión (admin, investigacion o usuario)
        $rolUsuario = session()->get('usuario_rol');

        // 3. Si la ruta tiene roles definidos y el rol actual no está permitido, bloquear acceso
        if ($rolesPermitidos !== null && ! in_array($rolUsuario, $rolesPermitidos)) {
            return redirect()->to(site_url('acceso-denegado'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita ninguna acción después de cargar la vista
        return null;
    }
}
