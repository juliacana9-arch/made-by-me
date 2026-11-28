<?php
require_once __DIR__ . '/helpers.php';

$paginaActual = basename($_SERVER['PHP_SELF']);
$rutaBase = $rutaBase ?? '';
$home = ($paginaActual === 'index.php' && $rutaBase === '') ? '' : $rutaBase . 'index.php';
$usuarioSesion = usuario_actual();
$totalCarrito = contar_carrito();
$pageTitle = $pageTitle ?? 'MADE BY ME | Hazlo único, hazlo tuyo';
$pageDescription = $pageDescription ?? 'MADE BY ME - Almohadas, sábanas, cobijas, camisetas, tazas y más, personalizados con bordado, serigrafía y sublimación.';
$heroTransparente = $heroTransparente ?? false;
$esAdminSesion = es_admin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $rutaBase ?>css/styles.css?v=<?= filemtime(__DIR__ . '/../css/styles.css') ?>">
</head>
<body>

<?php include __DIR__ . '/icons.php'; ?>

<!-- ===================== HEADER ===================== -->
<header class="site-header<?= $heroTransparente ? ' is-transparent' : '' ?>" id="siteHeader">
  <div class="container header-inner">
    <a href="<?= $home ?: '#inicio' ?>" class="logo">
      <img class="logo-mark" src="<?= $rutaBase ?>img/logo.png" alt="MADE BY ME">
      <span class="logo-text">
        <span class="logo-name">MADE BY ME</span>
        <span class="logo-tagline">Hazlo único, hazlo tuyo</span>
      </span>
    </a>
    <nav class="main-nav" id="mainNav">
      <a href="<?= $home ?: '#inicio' ?>">Inicio</a>
      <?php if ($esAdminSesion): ?>
        <a href="<?= $rutaBase ?>admin/productos.php" class="<?= $paginaActual === 'productos.php' ? 'is-current' : '' ?>">Productos</a>
        <a href="<?= $rutaBase ?>admin/pedidos.php" class="<?= $paginaActual === 'pedidos.php' ? 'is-current' : '' ?>">Pedidos</a>
      <?php else: ?>
        <a href="<?= $home ?>#nosotros">Bordado</a>
        <a href="<?= $home ?>#serigrafia">Serigrafía</a>
        <a href="<?= $home ?>#sublimacion">Sublimación</a>
        <a href="<?= $home ?>#personalizados">Personalizados</a>
        <a href="<?= $home ?>#esencia">Misión y Visión</a>
        <a href="<?= $home ?>#contacto">Contacto</a>
      <?php endif; ?>
      <?php if ($usuarioSesion): ?>
        <?php if (!$esAdminSesion): ?>
          <a href="<?= $rutaBase ?>mi-cuenta.php" class="nav-login-item"><svg class="icon icon-sm"><use href="#icon-user"/></svg> Mi Cuenta</a>
        <?php endif; ?>
        <a href="<?= $rutaBase ?>logout.php" class="nav-login-item">Cerrar Sesión</a>
      <?php else: ?>
        <a href="<?= $rutaBase ?>login.php" class="nav-login-item"><svg class="icon icon-sm"><use href="#icon-user"/></svg> Iniciar Sesión</a>
      <?php endif; ?>
    </nav>
    <div class="header-actions">
      <?php if (!$esAdminSesion): ?>
        <a href="<?= $rutaBase ?>favoritos.php" class="icon-link" aria-label="Favoritos">
          <svg class="icon"><use href="#icon-heart"/></svg>
        </a>
        <a href="<?= $rutaBase ?>carrito.php" class="icon-link icon-link-cart" aria-label="Carrito">
          <svg class="icon"><use href="#icon-cart"/></svg>
          <?php if ($totalCarrito > 0): ?><span class="cart-badge"><?= $totalCarrito ?></span><?php endif; ?>
        </a>
      <?php endif; ?>
      <?php if ($usuarioSesion): ?>
        <a href="<?= $esAdminSesion ? $rutaBase . 'admin/productos.php' : $rutaBase . 'mi-cuenta.php' ?>" class="link-login">
          <svg class="icon icon-sm"><use href="#icon-user"/></svg>
          <?= e(explode(' ', $usuarioSesion['nombre'])[0]) ?><?= $esAdminSesion ? ' (Admin)' : '' ?>
        </a>
        <a href="<?= $rutaBase ?>logout.php" class="link-login link-logout">Cerrar Sesión</a>
      <?php else: ?>
        <a href="<?= $rutaBase ?>login.php" class="link-login">
          <svg class="icon icon-sm"><use href="#icon-user"/></svg>
          Iniciar Sesión
        </a>
      <?php endif; ?>
      <?php if ($esAdminSesion): ?>
        <a href="<?= $rutaBase ?>admin/productos.php" class="btn btn-primary btn-sm">Gestionar Tienda</a>
      <?php else: ?>
        <a href="<?= $rutaBase ?>tienda.php" class="btn btn-primary btn-sm">Ir a la Tienda</a>
      <?php endif; ?>
      <button class="nav-toggle" id="navToggle" aria-label="Abrir menú">
        <svg class="icon"><use href="#icon-menu"/></svg>
      </button>
    </div>
  </div>
</header>
