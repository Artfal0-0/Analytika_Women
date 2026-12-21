<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('/'));
        }

        return view('auth/login', [
            'titulo' => 'Iniciar Sesión',
        ]);
    }

    public function authenticate(): RedirectResponse
    {
        $correo   = trim((string) $this->request->getPost('correo'));
        $password = (string) $this->request->getPost('password');

        if ($correo === '' || $password === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresa tu correo electrónico y contraseña.');
        }

        $usuarioModel = new UsuarioModel();
        $usuario      = $usuarioModel->buscarPorCorreo($correo);

        if (! $usuario || ! password_verify($password, $usuario['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Correo o contraseña incorrectos.');
        }

        if ((int) $usuario['activo'] !== 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tu cuenta está inactiva. Contacta al administrador.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn'     => true,
            'usuario_id'     => (int) $usuario['id'],
            'usuario_nombre' => $usuario['nombre'],
            'usuario_correo' => $usuario['correo'],
            'usuario_rol'    => $usuario['rol_nombre'],
        ]);

        return redirect()->to(site_url('/'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('login'))
            ->with('mensaje', 'Sesión cerrada correctamente.');
    }

    public function accesoDenegado(): string
    {
        $this->response->setStatusCode(403);

        return view('errors/acceso_denegado', [
            'titulo' => 'Acceso denegado',
        ]);
    }
}
