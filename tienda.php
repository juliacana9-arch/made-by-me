<?php
require_once __DIR__ . '/includes/helpers.php';
$usuario = requiere_sesion('login.php');

if (es_admin()) {
    header('Location: admin/productos.php');
    exit;
}

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
$categoriasPorId = array_column($categorias, null, 'id');

$categoriaSlug = $_GET['categoria'] ?? '';
$categoriaActiva = null;
foreach ($categorias as $cat) {
    if ($cat['slug'] === $categoriaSlug) {
        $categoriaActiva = $cat;
        break;
    }
}

if ($categoriaActiva) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE disponible = 1 AND categoria_id = ? ORDER BY destacado DESC, nombre');
    $stmt->execute([$categoriaActiva['id']]);
} else {
    $stmt = $pdo->query('SELECT * FROM productos WHERE disponible = 1 ORDER BY destacado DESC, categoria_id, nombre');
}
$productos = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT producto_id FROM favoritos WHERE usuario_id = ?');
$stmt->execute([$usuario['id']]);
$favoritosIds = array_column($stmt->fetchAll(), 'producto_id');

$mensaje = '';
if (($_GET['msg'] ?? '') === 'carrito') $mensaje = 'Producto agregado al carrito.';
if (($_GET['msg'] ?? '') === 'favorito') $mensaje = 'Actualizamos tus favoritos.';

$pageTitle = 'Tienda | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="shop-hero">
  <svg class="wave-decor wave-decor-shop" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>
  <div class="blob-decor blob-decor-lima" aria-hidden="true"></div>
  <div class="container">
    <p class="eyebrow">— Tienda</p>
    <h1>Todos nuestros productos personalizados</h1>
    <p class="lead">Explora por técnica o mira todo el catálogo. Envío gratis en todos los pedidos.</p>
  </div>
</section>

<section class="shop">
  <div class="blob-decor blob-decor-plum2" aria-hidden="true"></div>
  <div class="container">
    <?php if ($mensaje): ?>
      <p class="shop-toast"><svg class="icon icon-sm"><use href="#icon-check"/></svg> <?= e($mensaje) ?></p>
    <?php endif; ?>

    <?php
    $imagenCategoria = [
        'bordado' => 'img/about-embroidery.jpg',
        'serigrafia' => 'img/about-serigrafia.jpg',
        'sublimacion' => 'img/merch-taza-blanca.jpg',
        'personalizados' => 'img/personalizado-marco-mascota.webp',
    ];
    ?>
    <p class="category-row-label">Compra por categoría</p>
    <div class="category-row">
      <a href="tienda.php" class="category-circle-item <?= !$categoriaActiva ? 'is-active' : '' ?>">
        <span class="category-circle category-circle-all"><svg class="icon"><use href="#icon-package"/></svg></span>
        <span class="category-circle-label">Todos</span>
      </a>
      <?php foreach ($categorias as $cat): ?>
        <a href="tienda.php?categoria=<?= e($cat['slug']) ?>" class="category-circle-item <?= ($categoriaActiva && $categoriaActiva['slug'] === $cat['slug']) ? 'is-active' : '' ?>">
          <span class="category-circle">
            <img src="<?= e($imagenCategoria[$cat['slug']] ?? 'img/logo.png') ?>" alt="<?= e($cat['nombre']) ?>">
          </span>
          <span class="category-circle-label"><?= e($cat['nombre']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <h2 class="shop-section-title"><?= $categoriaActiva ? e($categoriaActiva['nombre']) : 'Todos los productos' ?></h2>

    <?php if (empty($productos)): ?>
      <p>No hay productos disponibles en esta categoría por el momento.</p>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($productos as $p): ?>
          <?php $esFavorito = in_array($p['id'], $favoritosIds); ?>
          <article class="product-card">
            <a href="producto.php?id=<?= (int) $p['id'] ?>" class="product-media-link">
              <div class="product-media">
                <img src="<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>" loading="lazy">
                <?php if ($p['destacado']): ?><span class="product-badge">Destacado</span><?php endif; ?>
              </div>
            </a>
            <form method="post" action="actions/favoritos.php" class="product-fav-form">
              <input type="hidden" name="producto_id" value="<?= (int) $p['id'] ?>">
              <input type="hidden" name="redirect" value="tienda.php<?= $categoriaActiva ? '?categoria=' . e($categoriaActiva['slug']) : '' ?>">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <button type="submit" class="product-fav-btn <?= $esFavorito ? 'is-active' : '' ?>" aria-label="Favorito">
                <svg class="icon"><use href="#<?= $esFavorito ? 'icon-heart-fill' : 'icon-heart' ?>"/></svg>
              </button>
            </form>
            <div class="product-body">
              <span class="product-category"><?= e($categoriasPorId[$p['categoria_id']]['nombre'] ?? '') ?></span>
              <h3><a href="producto.php?id=<?= (int) $p['id'] ?>"><?= e($p['nombre']) ?></a></h3>
              <p class="product-desc"><?= e($p['descripcion']) ?></p>
              <div class="product-footer">
                <span class="product-price"><?= precio((float) $p['precio']) ?></span>
                <a href="producto.php?id=<?= (int) $p['id'] ?>" class="btn btn-primary btn-sm">
                  <svg class="icon icon-sm"><use href="#icon-cart"/></svg>
                  <span class="btn-label">Ver y Personalizar</span>
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
