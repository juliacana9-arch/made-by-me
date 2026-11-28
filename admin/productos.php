<?php
require_once __DIR__ . '/../includes/helpers.php';
requiere_admin();

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
$categoriasPorId = array_column($categorias, null, 'id');

$filtroCategoria = $_GET['categoria'] ?? '';
$filtroDestacados = ($_GET['destacados'] ?? '') === '1';

$sql = 'SELECT * FROM productos';
$params = [];
if ($filtroCategoria !== '' && isset(array_column($categorias, null, 'slug')[$filtroCategoria])) {
    $catId = array_column($categorias, null, 'slug')[$filtroCategoria]['id'];
    $sql .= ' WHERE categoria_id = ?';
    $params[] = $catId;
} elseif ($filtroDestacados) {
    $sql .= ' WHERE destacado = 1';
}
$sql .= ' ORDER BY categoria_id, nombre';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$mensaje = '';
if (($_GET['msg'] ?? '') === 'guardado') $mensaje = 'Producto guardado correctamente.';
if (($_GET['msg'] ?? '') === 'eliminado') $mensaje = 'Producto eliminado.';

$pageTitle = 'Gestión de Productos | MADE BY ME';
$rutaBase = '../';
include __DIR__ . '/../includes/header.php';
?>

<section class="shop-hero">
  <div class="container">
    <p class="eyebrow">— Panel de Administración</p>
    <h1>Gestión de productos</h1>
    <p class="lead">Aquí tú controlas la tienda: agrega, edita o elimina productos.</p>
  </div>
</section>

<section class="shop">
  <div class="container">
    <?php if ($mensaje): ?>
      <p class="shop-toast"><svg class="icon icon-sm"><use href="#icon-check"/></svg> <?= e($mensaje) ?></p>
    <?php endif; ?>

    <div class="admin-toolbar">
      <div class="hashtag-row admin-filter-row">
        <a href="productos.php" class="hashtag-pill <?= ($filtroCategoria === '' && !$filtroDestacados) ? 'is-active' : '' ?>">Todos</a>
        <?php foreach ($categorias as $cat): ?>
          <a href="productos.php?categoria=<?= e($cat['slug']) ?>" class="hashtag-pill <?= $filtroCategoria === $cat['slug'] ? 'is-active' : '' ?>"><?= e($cat['nombre']) ?></a>
        <?php endforeach; ?>
        <a href="productos.php?destacados=1" class="hashtag-pill <?= $filtroDestacados ? 'is-active' : '' ?>">
          <svg class="icon icon-sm"><use href="#icon-star"/></svg> Destacados
        </a>
      </div>
      <a href="producto-editar.php" class="btn btn-primary btn-sm">
        <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Agregar Producto
      </a>
    </div>

    <?php if (empty($productos)): ?>
      <p>No hay productos todavía.</p>
    <?php else: ?>
      <div class="admin-product-list">
        <?php foreach ($productos as $p): ?>
          <div class="admin-product-row <?= !$p['disponible'] ? 'is-hidden-product' : '' ?>">
            <img src="../<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>" class="admin-product-thumb">
            <div class="admin-product-info">
              <strong><?= e($p['nombre']) ?></strong>
              <span class="order-date"><?= e($categoriasPorId[$p['categoria_id']]['nombre'] ?? '') ?></span>
            </div>
            <span class="admin-product-price"><?= precio((float) $p['precio']) ?></span>
            <span class="admin-product-badges">
              <?php if ($p['destacado']): ?><span class="order-status order-status-pendiente">Destacado</span><?php endif; ?>
              <span class="order-status <?= $p['disponible'] ? 'order-status-entregado' : 'order-status-cancelado' ?>"><?= $p['disponible'] ? 'Visible' : 'Oculto' ?></span>
            </span>
            <div class="admin-product-actions">
              <a href="producto-editar.php?id=<?= (int) $p['id'] ?>" class="link-arrow">Editar <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
              <form method="post" action="actions/producto_eliminar.php" onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.');">
                <input type="hidden" name="producto_id" value="<?= (int) $p['id'] ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="cart-remove-btn" aria-label="Eliminar">
                  <svg class="icon icon-sm"><use href="#icon-trash"/></svg>
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
