<?php
helper('url');
$isLoggedIn    = (bool) session()->get('isLoggedIn');
$usuarioNombre = (string) session()->get('usuario_nombre');
$rol           = (string) session()->get('usuario_rol');

$etiquetasRol = [
    'admin'         => 'Admin',
    'investigacion' => 'Grupo de Investigación',
    'usuario'       => 'Usuario',
];
$rolLabel = $etiquetasRol[$rol] ?? ucfirst($rol);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo ?? 'Analytika Women') ?> - Analytika Women</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #1f2937;
            background: #f3f4f6;
            font-family: Arial, sans-serif;
        }

        .site-header {
            width: 100%;
            background: #172554;
            color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.14);
        }

        .header-content {
            width: min(100% - 32px, 1328px);
            margin: 0 auto;
            min-height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 10px 0;
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 14px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: #e0e7ff;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s, color 0.18s;
        }

        .dropdown-toggle .caret {
            font-size: 0.7rem;
            transition: transform 0.18s;
        }

        .dropdown:hover > .dropdown-toggle,
        .dropdown-toggle:focus-visible {
            background: #ffffff;
            color: #172554;
            outline: none;
        }

        .dropdown:hover > .dropdown-toggle .caret {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 230px;
            padding-top: 8px;
            z-index: 1000;
        }

        .dropdown-menu-inner {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
            padding: 6px;
            list-style: none;
            margin: 0;
        }

        .dropdown:hover > .dropdown-menu {
            display: block;
        }

        .dropdown-menu-inner li a {
            display: block;
            padding: 9px 12px;
            border-radius: 6px;
            color: #1f2937;
            text-decoration: none;
            font-size: 0.92rem;
            transition: background 0.15s, color 0.15s;
        }

        .dropdown-menu-inner li a:hover,
        .dropdown-menu-inner li a:focus-visible {
            background: #eff6ff;
            color: #172554;
            outline: none;
        }

        .dropdown-divider {
            height: 1px;
            margin: 6px 8px;
            background: #e5e7eb;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #e0e7ff;
        }

        .role-badge {
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            letter-spacing: 0.02em;
        }

        .auth-btn {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 7px;
            background: #ffffff;
            color: #172554;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.18s;
        }

        .auth-btn:hover {
            background: #dbeafe;
        }

        main {
            width: min(100% - 32px, 1328px);
            margin: 32px auto;
        }

        .empty-view-box {
            min-height: 420px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 36px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .empty-view-box h1 {
            margin: 6px 0 12px;
            color: #172554;
            font-size: 1.75rem;
        }

        .empty-view-box p {
            margin: 0;
            color: #4b5563;
        }

        .section-breadcrumb {
            display: inline-block;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #1d4ed8;
        }

        .denied-box {
            border-color: #fecaca;
        }

        .denied-box h1 {
            color: #991b1b;
        }

        .btn-volver {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            border-radius: 7px;
            background: #172554;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
        }

        .btn-volver:hover {
            background: #1e3a8a;
        }

        /* Estilos compartidos para las vistas de Presentación Institucional */
        .inst-card {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 36px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        .inst-card h1 {
            margin: 6px 0 16px;
            color: #172554;
            font-size: 1.9rem;
        }

        .inst-card h2 {
            margin: 26px 0 12px;
            color: #1e3a8a;
            font-size: 1.25rem;
        }

        .inst-lead {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #374151;
            margin: 0 0 20px;
        }

        .inst-text {
            line-height: 1.65;
            color: #4b5563;
            margin: 0 0 14px;
        }

        .inst-highlight {
            background: #eff6ff;
            border-left: 4px solid #172554;
            border-radius: 6px;
            padding: 20px 24px;
            margin: 20px 0;
            color: #1e3a8a;
            font-size: 1.08rem;
            line-height: 1.7;
        }

        .inst-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .inst-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
        }

        .inst-item h3 {
            margin: 0 0 8px;
            color: #172554;
            font-size: 1.05rem;
        }

        .inst-item p {
            margin: 0;
            color: #4b5563;
            line-height: 1.55;
            font-size: 0.95rem;
        }

        .inst-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .inst-table th,
        .inst-table td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.95rem;
        }

        .inst-table th {
            width: 240px;
            color: #172554;
            background: #f8fafc;
        }

        .inst-nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .inst-nav-links a {
            padding: 9px 15px;
            border-radius: 7px;
            background: #172554;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .inst-nav-links a:hover {
            background: #1e3a8a;
        }

        .timeline {
            list-style: none;
            padding: 0;
            margin: 20px 0 0;
            border-left: 3px solid #172554;
        }

        .timeline li {
            position: relative;
            padding: 0 0 22px 24px;
        }

        .timeline li:last-child {
            padding-bottom: 0;
        }

        .timeline li::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 4px;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #1d4ed8;
            border: 2px solid #ffffff;
        }

        .timeline strong {
            display: block;
            color: #172554;
            margin-bottom: 4px;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <nav class="main-nav" aria-label="Navegación principal">
                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <button type="button" class="dropdown-toggle" aria-expanded="false">
                            Presentación Institucional <span class="caret">&#9662;</span>
                        </button>
                        <div class="dropdown-menu">
                            <ul class="dropdown-menu-inner">
                                <li><a href="<?= base_url('presentacion/quienes-somos') ?>">Quiénes somos</a></li>
                                <li class="dropdown-divider" role="separator"></li>
                                <li><a href="<?= base_url('presentacion/historia') ?>">Historia</a></li>
                                <li><a href="<?= base_url('presentacion/mision') ?>">Misión</a></li>
                                <li><a href="<?= base_url('presentacion/vision') ?>">Visión</a></li>
                                <li><a href="<?= base_url('presentacion/valores') ?>">Valores</a></li>
                                <li><a href="<?= base_url('presentacion/ejes-estrategicos') ?>">Ejes estratégicos</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button type="button" class="dropdown-toggle" aria-expanded="false">
                            Áreas de Trabajo <span class="caret">&#9662;</span>
                        </button>
                        <div class="dropdown-menu">
                            <ul class="dropdown-menu-inner">
                                <li><a href="<?= base_url('areas/tecnologia') ?>">Tecnología</a></li>
                                <li><a href="<?= base_url('areas/ciencia-datos') ?>">Ciencia de Datos</a></li>
                                <li><a href="<?= base_url('areas/investigacion') ?>">Investigación</a></li>
                                <li><a href="<?= base_url('areas/formacion') ?>">Formación</a></li>
                                <li><a href="<?= base_url('areas/consultoria') ?>">Consultoría</a></li>
                                <li><a href="<?= base_url('areas/responsabilidad-social') ?>">Responsabilidad Social</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button type="button" class="dropdown-toggle" aria-expanded="false">
                            Contacto <span class="caret">&#9662;</span>
                        </button>
                        <div class="dropdown-menu">
                            <ul class="dropdown-menu-inner">
                                <li><a href="<?= base_url('contacto/formulario') ?>">Formulario Inteligente</a></li>
                            </ul>
                        </div>
                    </div>

                    <?php if (in_array($rol, ['admin', 'investigacion'], true)): ?>
                        <div class="dropdown">
                            <button type="button" class="dropdown-toggle" aria-expanded="false">
                                Catálogos <span class="caret">&#9662;</span>
                            </button>
                            <div class="dropdown-menu">
                                <ul class="dropdown-menu-inner">
                                    <li><a href="<?= base_url('catalogos/personal') ?>">Personal</a></li>
                                    <?php if ($rol === 'admin'): ?>
                                        <li><a href="<?= base_url('catalogos/usuarios') ?>">Gestión de Usuarios</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <div class="header-user">
                <?php if ($isLoggedIn): ?>
                    <div class="user-info">
                        <span><?= esc($usuarioNombre) ?></span>
                        <span class="role-badge"><?= esc($rolLabel) ?></span>
                    </div>
                    <a class="auth-btn" href="<?= base_url('logout') ?>">Cerrar sesión</a>
                <?php else: ?>
                    <a class="auth-btn" href="<?= base_url('login') ?>">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main>
