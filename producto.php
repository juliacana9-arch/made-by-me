<?php
require_once __DIR__ . '/includes/helpers.php';
$usuario = requiere_sesion('login.php');
if (es_admin()) { header('Location: admin/productos.php'); exit; }

$productoId = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ? AND disponible = 1');
$stmt->execute([$productoId]);
$producto = $stmt->fetch();
if (!$producto) {
    header('Location: tienda.php');
    exit;
}

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY id')->fetchAll();
$categoriasPorId = array_column($categorias, null, 'id');
$categoria = $categoriasPorId[$producto['categoria_id']] ?? null;

$stmt = $pdo->prepare('SELECT imagen FROM producto_imagenes WHERE producto_id = ? ORDER BY orden LIMIT 7');
$stmt->execute([$productoId]);
$galeria = array_column($stmt->fetchAll(), 'imagen');
if (empty($galeria)) {
    $galeria = [$producto['imagen']];
} elseif (!in_array($producto['imagen'], $galeria, true)) {
    array_unshift($galeria, $producto['imagen']);
    $galeria = array_slice($galeria, 0, 7);
}

$stmt = $pdo->prepare('SELECT nombre FROM producto_colores WHERE producto_id = ? ORDER BY orden');
$stmt->execute([$productoId]);
$colores = array_column($stmt->fetchAll(), 'nombre');

$stmt = $pdo->prepare('SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ?');
$stmt->execute([$usuario['id'], $productoId]);
$esFavorito = (bool) $stmt->fetch();

$mostrarTodos = ($_GET['relacionados'] ?? '') === 'todos';
if ($mostrarTodos) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE disponible = 1 AND id != ? ORDER BY destacado DESC, categoria_id, nombre');
    $stmt->execute([$productoId]);
} else {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE disponible = 1 AND categoria_id = ? AND id != ? ORDER BY destacado DESC, nombre LIMIT 8');
    $stmt->execute([$producto['categoria_id'], $productoId]);
}
$relacionados = $stmt->fetchAll();

$pageTitle = $producto['nombre'] . ' | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="shop-hero product-detail-hero">
  <div class="container">
    <p class="eyebrow product-breadcrumb">
      <a href="tienda.php">Tienda</a>
      <?php if ($categoria): ?> / <a href="tienda.php?categoria=<?= e($categoria['slug']) ?>"><?= e($categoria['nombre']) ?></a><?php endif; ?>
      / <?= e($producto['nombre']) ?>
    </p>
    <h1><?= e($producto['nombre']) ?></h1>
  </div>
</section>

<section class="shop product-detail">
  <div class="container">
    <div class="product-detail-layout">
      <div class="product-gallery">
        <div class="product-gallery-main">
          <?php if (count($galeria) > 1): ?>
            <button type="button" class="gallery-arrow gallery-arrow-left" id="galleryPrev" aria-label="Imagen anterior">
              <svg class="icon"><use href="#icon-arrow-right"/></svg>
            </button>
          <?php endif; ?>
          <img id="galleryMainImg" src="<?= e($galeria[0]) ?>" alt="<?= e($producto['nombre']) ?>">
          <?php if (count($galeria) > 1): ?>
            <button type="button" class="gallery-arrow gallery-arrow-right" id="galleryNext" aria-label="Imagen siguiente">
              <svg class="icon"><use href="#icon-arrow-right"/></svg>
            </button>
          <?php endif; ?>
        </div>
        <?php if (count($galeria) > 1): ?>
          <div class="product-gallery-thumbs" id="galleryThumbs">
            <?php foreach ($galeria as $i => $img): ?>
              <button type="button" class="gallery-thumb <?= $i === 0 ? 'is-active' : '' ?>" data-src="<?= e($img) ?>">
                <img src="<?= e($img) ?>" alt="Vista <?= $i + 1 ?>">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="product-info">
        <?php if ($categoria): ?><span class="product-category"><?= e($categoria['nombre']) ?></span><?php endif; ?>
        <h2 class="product-detail-title"><?= e($producto['nombre']) ?></h2>
        <p class="product-detail-price"><?= precio((float) $producto['precio']) ?></p>
        <?php if ($producto['descripcion']): ?>
          <p class="product-detail-desc"><?= nl2br(e($producto['descripcion'])) ?></p>
        <?php endif; ?>

        <form method="post" action="actions/carrito.php" enctype="multipart/form-data" class="product-detail-form">
          <input type="hidden" name="accion" value="agregar">
          <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">
          <input type="hidden" name="redirect" value="producto.php?id=<?= (int) $producto['id'] ?>">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <?php if ($colores): ?>
            <div class="product-option-group">
              <span class="product-option-label">Color / Estilo</span>
              <div class="color-swatch-row">
                <?php foreach ($colores as $i => $color): ?>
                  <label class="color-swatch">
                    <input type="radio" name="color" value="<?= e($color) ?>" <?= $i === 0 ? 'checked' : '' ?> required>
                    <span><?= e($color) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if (count($galeria) > 1): ?>
            <div class="product-option-group">
              <span class="product-option-label">Elige el diseño que quieres</span>
              <div class="style-swatch-row">
                <?php foreach ($galeria as $i => $img): ?>
                  <label class="style-swatch">
                    <input type="radio" name="estilo_imagen" value="<?= e($img) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                    <img src="<?= e($img) ?>" alt="Diseño <?= $i + 1 ?>">
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <div class="product-option-group">
            <span class="product-option-label">Cantidad</span>
            <input type="number" name="cantidad" value="1" min="1" class="cart-qty-input">
          </div>

          <div class="customize-box">
            <h3 class="customize-title"><svg class="icon icon-sm"><use href="#icon-target"/></svg> Personaliza tu pieza</h3>
            <p class="customize-hint">Cuéntanos cómo lo quieres: texto, nombres, colores, fecha de entrega, etc. También puedes subir una imagen de referencia.</p>
            <label class="form-group">
              <span>Describe cómo lo quieres (opcional)</span>
              <textarea name="descripcion_personalizacion" rows="3" placeholder="Ej. Quiero el nombre &quot;Ana&quot; bordado en hilo dorado, entregar antes del 20..."></textarea>
            </label>
            <label class="form-group">
              <span>IMG Referencia (opcional)</span>
              <input type="file" name="imagen_referencia" accept=".jpg,.jpeg,.png,.webp,.jfif,.gif">
            </label>
          </div>

          <div class="product-detail-actions">
            <button type="submit" class="btn btn-primary form-submit">
              <svg class="icon icon-sm"><use href="#icon-cart"/></svg> Agregar al Carrito
            </button>
          </div>
        </form>

        <form method="post" action="actions/favoritos.php" class="product-fav-form-detail">
          <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">
          <input type="hidden" name="redirect" value="producto.php?id=<?= (int) $producto['id'] ?>">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <button type="submit" class="link-arrow product-fav-link">
            <svg class="icon icon-sm"><use href="#<?= $esFavorito ? 'icon-heart-fill' : 'icon-heart' ?>"/></svg>
            <?= $esFavorito ? 'Quitar de favoritos' : 'Agregar a favoritos' ?>
          </button>
        </form>
      </div>
    </div>

    <div class="related-head">
      <h2 class="shop-section-title">También te puede interesar</h2>
      <div class="hashtag-row">
        <a href="producto.php?id=<?= $productoId ?>" class="hashtag-pill <?= !$mostrarTodos ? 'is-active' : '' ?>">Misma categoría</a>
        <a href="producto.php?id=<?= $productoId ?>&relacionados=todos" class="hashtag-pill <?= $mostrarTodos ? 'is-active' : '' ?>">Todos los productos</a>
      </div>
    </div>

    <?php if (empty($relacionados)): ?>
      <p>No hay más productos para mostrar aquí todavía.</p>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($relacionados as $rp): ?>
          <article class="product-card">
            <a href="producto.php?id=<?= (int) $rp['id'] ?>" class="product-media-link">
              <div class="product-media">
                <img src="<?= e($rp['imagen']) ?>" alt="<?= e($rp['nombre']) ?>" loading="lazy">
                <?php if ($rp['destacado']): ?><span class="product-badge">Destacado</span><?php endif; ?>
              </div>
            </a>
            <div class="product-body">
              <span class="product-category"><?= e($categoriasPorId[$rp['categoria_id']]['nombre'] ?? '') ?></span>
              <h3><a href="producto.php?id=<?= (int) $rp['id'] ?>"><?= e($rp['nombre']) ?></a></h3>
              <div class="product-footer">
                <span class="product-price"><?= precio((float) $rp['precio']) ?></span>
                <a href="producto.php?id=<?= (int) $rp['id'] ?>" class="btn btn-primary btn-sm">Ver</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
