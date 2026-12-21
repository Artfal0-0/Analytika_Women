<?php

namespace App\Controllers;

use App\Models\FormacionModel;

class FormacionController extends BaseController
{
    protected $formacionModel;
    protected $db;

    public function __construct()
    {
        $this->formacionModel = new FormacionModel();
        $this->db = \Config\Database::connect();
    }

    private function moduloHabilitado(): bool
    {
        $configuracion = $this->db
            ->table('m4_configuracion')
            ->where('id', 1)
            ->get()
            ->getRowArray();

        return $configuracion !== null
            && (int) $configuracion['habilitado'] === 1;
    }

    // LISTAR FORMACIONES
    public function index()
    {
        $rol = session()->get('usuario_rol');

        // El administrador va siempre a su panel (aunque el módulo esté deshabilitado)
        if ($rol === 'admin') {
            return redirect()->to(site_url('admin/formacion'));
        }

        if (!$this->moduloHabilitado()) {
            return view('formacion/deshabilitado');
        }

        $formaciones = $this->formacionModel
            ->orderBy('fecha_inicio', 'DESC')
            ->findAll();

        $datos = [
            'titulo' => 'Formación Continua y Eventos',
            'formaciones' => $formaciones
        ];

        if ($rol === 'investigacion') {
            return view('formacion/investigacion', $datos);
        }

        return view('formacion/index', $datos);
    }

    // PANEL ADMINISTRATIVO
    public function admin()
    {
        return view('formacion/admin', [
            'titulo' => 'Administración del Módulo 4',
            'habilitado' => $this->moduloHabilitado()
        ]);
    }

    // HABILITAR O DESHABILITAR
    public function habilitar()
    {
        $estado = $this->request->getPost('habilitado');

        if (!in_array($estado, ['0', '1'], true)) {
            return redirect()->to(site_url('admin/formacion'))
                ->with('error', 'Estado no válido.');
        }

        $this->db->table('m4_configuracion')
            ->where('id', 1)
            ->update([
                'habilitado' => (int) $estado,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        return redirect()->to(site_url('admin/formacion'))
            ->with('mensaje', 'Estado del módulo actualizado.');
    }

    // FORMULARIO CREAR
    public function crear()
    {
        return view('formacion/crear', [
            'titulo' => 'Registrar nuevo proyecto'
        ]);
    }

    // GUARDAR NUEVO PROYECTO
    public function guardar()
    {
        $usuarioId = session()->get('usuario_id');

        if (!$usuarioId) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo identificar al usuario.');
        }

        $reglas = [
            'area_trabajo' => 'required|max_length[150]',
            'titulo' => 'required|max_length[150]',
            'institucion' => 'permit_empty|max_length[150]',
            'descripcion' => 'required',
            'tipo' => 'required|in_list[curso,evento]',
            'modalidad' => 'required|in_list[virtual,presencial,hibrida]',
            'fecha_inicio' => 'required|valid_date[Y-m-d]',
            'fecha_fin' => 'required|valid_date[Y-m-d]',
            'enlace_virtual' => 'permit_empty|valid_url|max_length[500]',
            'imagen' => 'permit_empty|is_image[imagen]|max_size[imagen,2048]'
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $imagen = $this->request->getFile('imagen');
        $nombreImagen = null;

        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $carpeta = FCPATH . 'uploads/formaciones/';

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            $nombreImagen = $imagen->getRandomName();
            $imagen->move($carpeta, $nombreImagen);
        }

        $this->formacionModel->insert([
            'area_trabajo' => $this->request->getPost('area_trabajo'),
            'titulo' => $this->request->getPost('titulo'),
            'institucion' => $this->request->getPost('institucion'),
            'descripcion' => $this->request->getPost('descripcion'),
            'tipo' => $this->request->getPost('tipo'),
            'modalidad' => $this->request->getPost('modalidad'),
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_fin' => $this->request->getPost('fecha_fin'),
            'enlace_virtual' => $this->request->getPost('enlace_virtual'),
            'imagen' => $nombreImagen,
            'estado' => 'borrador',
            'creado_por' => $usuarioId
        ]);

        return redirect()->to(site_url('areas/formacion'))
            ->with('mensaje', 'Proyecto registrado correctamente.');
    }

    // FORMULARIO EDITAR
    public function editar($id)
    {
        $formacion = $this->formacionModel->find($id);

        if (!$formacion) {
            return redirect()->to(site_url('areas/formacion'))
                ->with('error', 'Proyecto no encontrado.');
        }

        return view('formacion/editar', [
            'titulo' => 'Editar proyecto',
            'formacion' => $formacion
        ]);
    }

    // ACTUALIZAR PROYECTO
    public function actualizar($id)
    {
        $formacion = $this->formacionModel->find($id);

        if (!$formacion) {
            return redirect()->to(site_url('areas/formacion'))
                ->with('error', 'Proyecto no encontrado.');
        }

        $reglas = [
            'area_trabajo' => 'required|max_length[150]',
            'titulo' => 'required|max_length[150]',
            'institucion' => 'permit_empty|max_length[150]',
            'descripcion' => 'required',
            'tipo' => 'required|in_list[curso,evento]',
            'modalidad' => 'required|in_list[virtual,presencial,hibrida]',
            'fecha_inicio' => 'required|valid_date[Y-m-d]',
            'fecha_fin' => 'required|valid_date[Y-m-d]',
            'enlace_virtual' => 'permit_empty|valid_url|max_length[500]',
            'imagen' => 'permit_empty|is_image[imagen]|max_size[imagen,2048]'
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $nombreImagen = $formacion['imagen'];

        $imagen = $this->request->getFile('imagen');

        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $carpeta = FCPATH . 'uploads/formaciones/';

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            $nuevoNombre = $imagen->getRandomName();
            $imagen->move($carpeta, $nuevoNombre);

            if ($nombreImagen && is_file($carpeta . $nombreImagen)) {
                unlink($carpeta . $nombreImagen);
            }

            $nombreImagen = $nuevoNombre;
        }

        $this->formacionModel->update($id, [
            'area_trabajo' => $this->request->getPost('area_trabajo'),
            'titulo' => $this->request->getPost('titulo'),
            'institucion' => $this->request->getPost('institucion'),
            'descripcion' => $this->request->getPost('descripcion'),
            'tipo' => $this->request->getPost('tipo'),
            'modalidad' => $this->request->getPost('modalidad'),
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_fin' => $this->request->getPost('fecha_fin'),
            'enlace_virtual' => $this->request->getPost('enlace_virtual'),
            'imagen' => $nombreImagen
        ]);

        return redirect()->to(site_url('areas/formacion'))
            ->with('mensaje', 'Proyecto actualizado correctamente.');
    }

    // ELIMINAR PROYECTO
    public function eliminar($id)
    {
        $formacion = $this->formacionModel->find($id);

        if (!$formacion) {
            return redirect()->to(site_url('areas/formacion'))
                ->with('error', 'Proyecto no encontrado.');
        }

        if (!empty($formacion['imagen'])) {
            $ruta = FCPATH . 'uploads/formaciones/' . $formacion['imagen'];

            if (is_file($ruta)) {
                unlink($ruta);
            }
        }

        $this->formacionModel->delete($id);

        return redirect()->to(site_url('areas/formacion'))
            ->with('mensaje', 'Proyecto eliminado correctamente.');
    }
}