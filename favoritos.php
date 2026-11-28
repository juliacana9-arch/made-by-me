<?php
require_once __DIR__ . '/includes/helpers.php';
$usuario = requiere_sesion('login.php');
if (es_admin()) { header('Location: admin/productos.php'); exit; }

$stmt = $pdo->prepare(
    'SELECT p.* FROM favoritos f JOIN productos p ON p.id = f.producto_id
     WHERE f.usuario_id = ? ORDER BY f.agregado_en DESC'
);
$stmt->execute([$usuario['id']]);
$favoritos = $stmt->fetchAll();

$pageTitle = 'Favoritos | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="shop-hero">
  <div class="container">
    <p class="eyebrow">— Tus Favoritos</p>
    <h1>Productos que te encantaron</h1>
  </div>
</section>

<section class="shop">
  <div class="container">
    <?php if (empty($favoritos)): ?>
      <p>Aún no tienes favoritos. <a href="tienda.php" class="link-arrow">Explorar la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a></p>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($favoritos as $p): ?>
          <article class="product-card">
            <a href="producto.php?id=<?= (int) $p['id'] ?>" class="product-media-link">
              <div class="product-media">
                <img src="<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>" loading="lazy">
              </div>
            </a>
            <form method="post" action="actions/favoritos.php" class="product-fav-form">
              <input type="hidden" name="producto_id" value="<?= (int) $p['id'] ?>">
              <input type="hidden" name="redirect" value="favoritos.php">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <button type="submit" class="product-fav-btn is-active" aria-label="Quitar de favoritos">
                <svg class="icon"><use href="#icon-heart-fill"/></svg>
              </button>
            </form>
            <div class="product-body">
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
