<?php
require_once __DIR__ . '/../includes/helpers.php';
requiere_admin();

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY id')->fetchAll();

$productoId = (int) ($_GET['id'] ?? 0);
$producto = null;
if ($productoId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$productoId]);
    $producto = $stmt->fetch();
    if (!$producto) {
        header('Location: productos.php');
        exit;
    }
}

$mensaje = ($_GET['msg'] ?? '') === 'guardado' ? 'Producto guardado correctamente.' : '';
$avisoGaleria = $_SESSION['aviso_galeria'] ?? null;
unset($_SESSION['aviso_galeria']);

$galeriaExistente = [];
$coloresExistentes = [];
if ($productoId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM producto_imagenes WHERE producto_id = ? ORDER BY orden');
    $stmt->execute([$productoId]);
    $galeriaExistente = $stmt->fetchAll();

    $stmt = $pdo->prepare('SELECT nombre FROM producto_colores WHERE producto_id = ? ORDER BY orden');
    $stmt->execute([$productoId]);
    $coloresExistentes = array_column($stmt->fetchAll(), 'nombre');
}

$error = '';
$valores = [
    'nombre' => $producto['nombre'] ?? '',
    'categoria_id' => $producto['categoria_id'] ?? ($categorias[0]['id'] ?? ''),
    'descripcion' => $producto['descripcion'] ?? '',
    'precio' => $producto['precio'] ?? '',
    'destacado' => $producto['destacado'] ?? 0,
    'disponible' => $producto['disponible'] ?? 1,
    'colores' => $_SERVER['REQUEST_METHOD'] === 'POST' ? trim($_POST['colores'] ?? '') : implode(', ', $coloresExistentes),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido($_POST['csrf'] ?? null)) {
        $error = 'Tu sesión expiró, intenta de nuevo.';
    } else {
        $valores['nombre'] = trim($_POST['nombre'] ?? '');
        $valores['categoria_id'] = (int) ($_POST['categoria_id'] ?? 0);
        $valores['descripcion'] = trim($_POST['descripcion'] ?? '');
        $valores['precio'] = (float) ($_POST['precio'] ?? 0);
        $valores['destacado'] = isset($_POST['destacado']) ? 1 : 0;
        $valores['disponible'] = isset($_POST['disponible']) ? 1 : 0;

        $categoriasIds = array_column($categorias, 'id');

        if ($valores['nombre'] === '' || $valores['precio'] <= 0 || !in_array($valores['categoria_id'], $categoriasIds, true)) {
            $error = 'Completa el nombre, un precio válido y una categoría.';
        } elseif (empty($producto) && (empty($_FILES['imagen']['name']))) {
            $error = 'Selecciona una imagen para el producto.';
        } else {
            $rutaImagen = $producto['imagen'] ?? null;

            if (!empty($_FILES['imagen']['name'])) {
                $archivo = $_FILES['imagen'];
                $extensionesValidas = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'jfif' => 'image/jpeg'];
                $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

                if ($archivo['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Hubo un problema al subir la imagen.';
                } elseif (!isset($extensionesValidas[$ext])) {
                    $error = 'La imagen debe ser JPG, JFIF, PNG o WEBP.';
                } elseif ($archivo['size'] > 5 * 1024 * 1024) {
                    $error = 'La imagen no debe pesar más de 5 MB.';
                } else {
                    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($valores['nombre']));
                    $nombreArchivo = trim($slug, '-') . '-' . uniqid() . '.' . $ext;
                    $destino = __DIR__ . '/../img/' . $nombreArchivo;
                    if (move_uploaded_file($archivo['tmp_name'], $destino)) {
                        $rutaImagen = 'img/' . $nombreArchivo;
                    } else {
                        $error = 'No se pudo guardar la imagen.';
                    }
                }
            }

            if (!$error) {
                if ($producto) {
                    $stmt = $pdo->prepare(
                        'UPDATE productos SET categoria_id=?, nombre=?, descripcion=?, precio=?, imagen=?, destacado=?, disponible=? WHERE id=?'
                    );
                    $stmt->execute([
                        $valores['categoria_id'], $valores['nombre'], $valores['descripcion'], $valores['precio'],
                        $rutaImagen, $valores['destacado'], $valores['disponible'], $producto['id'],
                    ]);

                    if ($rutaImagen !== $producto['imagen']) {
                        $imagenesProtegidas = [
                            'img/catalog-pillows.jpg', 'img/catalog-sabanas.jpg', 'img/catalog-cobijas.jpg', 'img/catalog-bebe.jpg',
                            'img/about-embroidery.jpg', 'img/about-serigrafia.jpg', 'img/hero-embroidery.jpg',
                            'img/merch-bolsa.jpg', 'img/merch-camisetas.jpg', 'img/merch-taza-blanca.jpg', 'img/merch-tazas.jpg', 'img/merch-termos.jpg',
                            'img/logo.png',
                        ];
                        if (!in_array($producto['imagen'], $imagenesProtegidas, true)) {
                            $rutaVieja = realpath(__DIR__ . '/../' . $producto['imagen']);
                            $rutaImgDir = realpath(__DIR__ . '/../img');
                            if ($rutaVieja && $rutaImgDir && str_starts_with($rutaVieja, $rutaImgDir) && is_file($rutaVieja)) {
                                @unlink($rutaVieja);
                            }
                        }
                    }
                } else {
                    try {
                        $stmt = $pdo->prepare(
                            'INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, destacado, disponible) VALUES (?, ?, ?, ?, ?, ?, ?)'
                        );
                        $stmt->execute([
                            $valores['categoria_id'], $valores['nombre'], $valores['descripcion'], $valores['precio'],
                            $rutaImagen, $valores['destacado'], $valores['disponible'],
                        ]);
                    } catch (PDOException $ex) {
                        $error = 'Ya existe un producto con ese nombre.';
                    }
                }

                if (!$error) {
                    $productoIdGuardado = $producto ? (int) $producto['id'] : (int) $pdo->lastInsertId();

                    $pdo->prepare('DELETE FROM producto_colores WHERE producto_id = ?')->execute([$productoIdGuardado]);
                    if ($valores['colores'] !== '') {
                        $nombresColores = array_filter(array_map('trim', explode(',', $valores['colores'])), fn($c) => $c !== '');
                        $stmtColor = $pdo->prepare('INSERT INTO producto_colores (producto_id, nombre, orden) VALUES (?, ?, ?)');
                        $orden = 0;
                        foreach ($nombresColores as $nombreColor) {
                            $stmtColor->execute([$productoIdGuardado, $nombreColor, $orden++]);
                        }
                    }

                    $eliminarGaleria = array_map('intval', $_POST['eliminar_galeria'] ?? []);
                    if ($eliminarGaleria) {
                        $placeholders = implode(',', array_fill(0, count($eliminarGaleria), '?'));
                        $stmtSel = $pdo->prepare("SELECT * FROM producto_imagenes WHERE id IN ($placeholders) AND producto_id = ?");
                        $stmtSel->execute([...$eliminarGaleria, $productoIdGuardado]);
                        $rutaImgDir = realpath(__DIR__ . '/../img');
                        foreach ($stmtSel->fetchAll() as $imgFila) {
                            if ($imgFila['imagen'] === $rutaImagen) continue;
                            $rutaImg = realpath(__DIR__ . '/../' . $imgFila['imagen']);
                            if ($rutaImg && $rutaImgDir && str_starts_with($rutaImg, $rutaImgDir) && is_file($rutaImg)) {
                                @unlink($rutaImg);
                            }
                        }
                        $pdo->prepare("DELETE FROM producto_imagenes WHERE id IN ($placeholders) AND producto_id = ?")
                            ->execute([...$eliminarGaleria, $productoIdGuardado]);
                    }

                    $stmtCount = $pdo->prepare('SELECT COUNT(*) FROM producto_imagenes WHERE producto_id = ?');
                    $stmtCount->execute([$productoIdGuardado]);
                    $totalGaleria = (int) $stmtCount->fetchColumn();

                    $galeriaOmitidas = [];

                    if (!empty($_FILES['galeria_nuevas']['name'][0])) {
                        $extensionesGaleria = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
                        $stmtOrden = $pdo->prepare('SELECT COALESCE(MAX(orden),-1) FROM producto_imagenes WHERE producto_id = ?');
                        $stmtOrden->execute([$productoIdGuardado]);
                        $ordenSiguiente = (int) $stmtOrden->fetchColumn() + 1;
                        $stmtInsertImg = $pdo->prepare('INSERT INTO producto_imagenes (producto_id, imagen, orden) VALUES (?, ?, ?)');
                        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($valores['nombre'])), '-');

                        foreach ($_FILES['galeria_nuevas']['name'] as $i => $nombreArchivoOriginal) {
                            if ($nombreArchivoOriginal === '') continue;

                            if ($totalGaleria >= 7) {
                                $galeriaOmitidas[] = $nombreArchivoOriginal . ' — ya se alcanzó el máximo de 7 imágenes';
                                continue;
                            }
                            if ($_FILES['galeria_nuevas']['error'][$i] !== UPLOAD_ERR_OK) {
                                $galeriaOmitidas[] = $nombreArchivoOriginal . ' — hubo un error al subirla';
                                continue;
                            }
                            $extGal = strtolower(pathinfo($nombreArchivoOriginal, PATHINFO_EXTENSION));
                            if (!in_array($extGal, $extensionesGaleria, true)) {
                                $galeriaOmitidas[] = $nombreArchivoOriginal . ' — formato no permitido (usa JPG, PNG, WEBP o JFIF)';
                                continue;
                            }
                            if ($_FILES['galeria_nuevas']['size'][$i] > 5 * 1024 * 1024) {
                                $galeriaOmitidas[] = $nombreArchivoOriginal . ' — pesa más de 5 MB';
                                continue;
                            }

                            $nombreArchivo = $slug . '-gal-' . uniqid('', true) . '.' . $extGal;
                            $destinoGal = __DIR__ . '/../img/' . $nombreArchivo;
                            if (move_uploaded_file($_FILES['galeria_nuevas']['tmp_name'][$i], $destinoGal)) {
                                $stmtInsertImg->execute([$productoIdGuardado, 'img/' . $nombreArchivo, $ordenSiguiente++]);
                                $totalGaleria++;
                            } else {
                                $galeriaOmitidas[] = $nombreArchivoOriginal . ' — no se pudo guardar en el servidor';
                            }
                        }
                    }

                    if ($galeriaOmitidas) {
                        $_SESSION['aviso_galeria'] = $galeriaOmitidas;
                    }

                    header('Location: producto-editar.php?id=' . $productoIdGuardado . '&msg=guardado');
                    exit;
                }
            }
        }
    }
}

$pageTitle = ($producto ? 'Editar' : 'Agregar') . ' Producto | MADE BY ME';
$rutaBase = '../';
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
  <div class="container">
    <div class="checkout-form admin-product-form">
      <h3 class="checkout-section-title"><?= $producto ? 'Editar producto' : 'Agregar producto' ?></h3>

      <?php if ($mensaje): ?>
        <p class="shop-toast"><svg class="icon icon-sm"><use href="#icon-check"/></svg> <?= e($mensaje) ?></p>
      <?php endif; ?>

      <?php if ($avisoGaleria): ?>
        <div class="form-warning">
          <p><strong>Algunas imágenes de galería no se agregaron:</strong></p>
          <ul>
            <?php foreach ($avisoGaleria as $motivo): ?>
              <li><?= e($motivo) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($error): ?><p class="form-error"><?= e($error) ?></p><?php endif; ?>

      <form method="post" action="producto-editar.php<?= $producto ? '?id=' . (int) $producto['id'] : '' ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label class="form-group">
          <span>Nombre del producto</span>
          <input type="text" name="nombre" required value="<?= e($valores['nombre']) ?>">
        </label>

        <div class="form-row">
          <label class="form-group">
            <span>Categoría</span>
            <select name="categoria_id" required>
              <?php foreach ($categorias as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= (int) $valores['categoria_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="form-group">
            <span>Precio (Q)</span>
            <input type="number" name="precio" step="0.01" min="0.01" required value="<?= e((string) $valores['precio']) ?>">
          </label>
        </div>

        <label class="form-group">
          <span>Descripción</span>
          <textarea name="descripcion" rows="3"><?= e($valores['descripcion']) ?></textarea>
        </label>

        <label class="form-group">
          <span>Imagen principal<?= $producto ? ' (deja en blanco para mantener la actual)' : '' ?></span>
          <input type="file" name="imagen" accept=".jpg,.jpeg,.jfif,.png,.webp">
        </label>
        <?php if ($producto): ?>
          <img src="../<?= e($producto['imagen']) ?>" alt="" class="admin-product-preview">
        <?php endif; ?>

        <label class="form-group">
          <span>Colores / estilos disponibles (opcional, separados por coma)</span>
          <input type="text" name="colores" placeholder="Ej. Blanco, Negro, Vino" value="<?= e($valores['colores']) ?>">
        </label>

        <div class="form-group">
          <span>Galería de imágenes (hasta 7 en total, se muestran con flechas en la ficha del producto)</span>
          <?php if ($galeriaExistente): ?>
            <div class="admin-gallery-grid">
              <?php foreach ($galeriaExistente as $img): ?>
                <label class="admin-gallery-item">
                  <img src="../<?= e($img['imagen']) ?>" alt="">
                  <span class="admin-gallery-remove"><input type="checkbox" name="eliminar_galeria[]" value="<?= (int) $img['id'] ?>"> Eliminar</span>
                </label>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if (count($galeriaExistente) < 7): ?>
            <input type="file" name="galeria_nuevas[]" accept=".jpg,.jpeg,.jfif,.png,.webp" multiple>
            <p class="form-hint">Puedes agregar hasta <?= 7 - count($galeriaExistente) ?> imagen(es) más. Si quieres subir varias juntas, selecciónalas todas de una vez dentro de la misma ventana (mantén presionado Ctrl mientras haces clic en cada una) — si abres el selector varias veces, cada vez reemplaza tu elección anterior. También puedes guardar después de cada imagen y volver a editar para seguir agregando una por una.</p>
          <?php endif; ?>
        </div>

        <div class="admin-checkbox-row">
          <label class="admin-checkbox"><input type="checkbox" name="destacado" <?= $valores['destacado'] ? 'checked' : '' ?>> Producto destacado</label>
          <label class="admin-checkbox"><input type="checkbox" name="disponible" <?= $valores['disponible'] ? 'checked' : '' ?>> Visible en la tienda</label>
        </div>

        <button type="submit" class="btn btn-primary form-submit">Guardar Producto</button>
        <a href="productos.php" class="link-arrow cart-continue">Cancelar <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
