<?php
require_once __DIR__ . '/includes/helpers.php';
$usuario = requiere_sesion('login.php');
if (es_admin()) { header('Location: admin/productos.php'); exit; }

$stmt = $pdo->prepare(
    'SELECT c.id AS carrito_id, c.producto_id, c.cantidad, c.color, c.estilo_imagen, c.descripcion_personalizacion, c.imagen_referencia, p.nombre, p.precio, p.imagen
     FROM carrito c JOIN productos p ON p.id = c.producto_id
     WHERE c.usuario_id = ? ORDER BY c.agregado_en DESC'
);
$stmt->execute([$usuario['id']]);
$items = $stmt->fetchAll();

$subtotal = 0;
foreach ($items as $it) {
    $subtotal += $it['precio'] * $it['cantidad'];
}

$pageTitle = 'Carrito | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="shop-hero">
  <div class="container">
    <p class="eyebrow">— Tu Carrito</p>
    <h1>Revisa tu pedido</h1>
  </div>
</section>

<section class="shop">
  <div class="container">
    <?php if (empty($items)): ?>
      <p>Tu carrito está vacío. <a href="tienda.php" class="link-arrow">Ir a la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a></p>
    <?php else: ?>
      <div class="cart-layout">
        <div class="cart-list">
          <?php foreach ($items as $it): ?>
            <div class="cart-row">
              <img src="<?= e($it['estilo_imagen'] ?: $it['imagen']) ?>" alt="<?= e($it['nombre']) ?>" class="cart-row-img">
              <div class="cart-row-info">
                <h4><?= e($it['nombre']) ?></h4>
                <span class="cart-row-price"><?= precio((float) $it['precio']) ?> c/u</span>
                <?php if ($it['color'] || $it['descripcion_personalizacion'] || $it['imagen_referencia']): ?>
                  <div class="cart-row-custom">
                    <?php if ($it['color']): ?><span class="cart-custom-tag">Color: <?= e($it['color']) ?></span><?php endif; ?>
                    <?php if ($it['descripcion_personalizacion']): ?><p class="cart-custom-desc"><?= e($it['descripcion_personalizacion']) ?></p><?php endif; ?>
                    <?php if ($it['imagen_referencia']): ?>
                      <a href="<?= e($it['imagen_referencia']) ?>" target="_blank" class="cart-custom-ref">
                        <span class="cart-custom-ref-label">IMG Referencia</span>
                        <img src="<?= e($it['imagen_referencia']) ?>" alt="IMG Referencia">
                      </a>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
              <form method="post" action="actions/carrito.php" class="cart-qty-form">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="carrito_id" value="<?= (int) $it['carrito_id'] ?>">
                <input type="hidden" name="redirect" value="carrito.php">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="number" name="cantidad" value="<?= (int) $it['cantidad'] ?>" min="1" class="cart-qty-input">
                <button type="submit" class="link-arrow cart-update-btn">Actualizar</button>
              </form>
              <span class="cart-row-total"><?= precio((float) $it['precio'] * $it['cantidad']) ?></span>
              <form method="post" action="actions/carrito.php">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="carrito_id" value="<?= (int) $it['carrito_id'] ?>">
                <input type="hidden" name="redirect" value="carrito.php">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="cart-remove-btn" aria-label="Quitar">
                  <svg class="icon icon-sm"><use href="#icon-trash"/></svg>
                </button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>

        <aside class="cart-summary">
          <h3>Resumen</h3>
          <div class="cart-summary-row"><span>Subtotal</span><span><?= precio($subtotal) ?></span></div>
          <div class="cart-summary-row"><span>Envío</span><span class="cart-free">Gratis</span></div>
          <div class="cart-summary-row cart-summary-total"><span>Total</span><span><?= precio($subtotal) ?></span></div>
          <a href="checkout.php" class="btn btn-primary form-submit">Proceder al Pago</a>
          <a href="tienda.php" class="link-arrow cart-continue">Seguir comprando <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
