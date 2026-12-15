<?php

namespace App\Controllers;

/**
 * Controlador de las secciones del menú principal.
 * Cada método carga directamente su vista correspondiente.
 */
class SeccionesController extends BaseController
{
    // =========================================================
    // 1. PRESENTACIÓN INSTITUCIONAL (Vistas con información real)
    // =========================================================

    public function quienesSomos(): string
    {
        return view('presentacion/quienes_somos', [
            'titulo' => 'Quiénes Somos',
        ]);
    }

    public function historia(): string
    {
        return view('presentacion/historia', [
            'titulo' => 'Historia',
        ]);
    }

    public function mision(): string
    {
        return view('presentacion/mision', [
            'titulo' => 'Misión',
        ]);
    }

    public function vision(): string
    {
        return view('presentacion/vision', [
            'titulo' => 'Visión',
        ]);
    }

    public function valores(): string
    {
        return view('presentacion/valores', [
            'titulo' => 'Valores',
        ]);
    }

    public function ejesEstrategicos(): string
    {
        return view('presentacion/ejes_estrategicos', [
            'titulo' => 'Ejes Estratégicos',
        ]);
    }

    // =========================================================
    // 2. ÁREAS DE TRABAJO (Vistas vacías para los demás grupos)
    // =========================================================

    public function areaTecnologia(): string
    {
        return $this->vistaVacia('Áreas de Trabajo', 'Tecnología');
    }

    public function areaCienciaDatos(): string
    {
        return $this->vistaVacia('Áreas de Trabajo', 'Ciencia de Datos');
    }

    public function areaInvestigacion(): string
    {
        return $this->vistaVacia('Áreas de Trabajo', 'Investigación');
    }

    public function areaFormacion(): string
    {
        return $this->vistaVacia('Áreas de Trabajo', 'Formación');
    }

    public function areaConsultoria(): string
    {
        return $this->vistaVacia('Áreas de Trabajo', 'Consultoría');
    }

    public function areaResponsabilidadSocial(): string
    {
        return $this->vistaVacia('Áreas de Trabajo', 'Responsabilidad Social');
    }

    // =========================================================
    // 3. CONTACTO (Vista vacía)
    // =========================================================

    public function contactoFormulario(): string
    {
        return $this->vistaVacia('Contacto', 'Formulario Inteligente');
    }

    // =========================================================
    // 4. CATÁLOGOS (Vistas vacías - acceso restringido por rol)
    // =========================================================

    public function catalogoPersonal(): string
    {
        return $this->vistaVacia('Catálogos', 'Personal');
    }

    public function catalogoUsuarios(): string
    {
        return $this->vistaVacia('Catálogos', 'Gestión de Usuarios');
    }

    /**
     * Método auxiliar simple para reutilizar la plantilla vacía.
     */
    private function vistaVacia(string $categoria, string $subseccion): string
    {
        return view('secciones/vacia', [
            'titulo'     => $subseccion,
            'categoria'  => $categoria,
            'subseccion' => $subseccion,
        ]);
    }
}
