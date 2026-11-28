<?php
require_once __DIR__ . '/../includes/helpers.php';

$redirect = $_POST['redirect'] ?? 'tienda.php';
if (!preg_match('/^[a-zA-Z0-9_\-]+\.php(\?[a-zA-Z0-9_=&%.\-]*)?$/', $redirect)) {
    $redirect = 'tienda.php';
}

$usuario = usuario_actual();
if (!$usuario) {
    header('Location: ../login.php?next=' . urlencode($redirect));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido($_POST['csrf'] ?? null)) {
    header('Location: ../' . $redirect);
    exit;
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'agregar') {
    $productoId = (int) ($_POST['producto_id'] ?? 0);
    $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));
    $color = trim($_POST['color'] ?? '');
    $color = $color !== '' ? $color : null;
    $descripcion = trim($_POST['descripcion_personalizacion'] ?? '');
    $descripcion = $descripcion !== '' ? $descripcion : null;

    $stmt = $pdo->prepare('SELECT id, imagen FROM productos WHERE id = ? AND disponible = 1');
    $stmt->execute([$productoId]);
    $productoFila = $stmt->fetch();

    if ($productoId > 0 && $productoFila) {
        $estiloImagen = trim($_POST['estilo_imagen'] ?? '');
        if ($estiloImagen !== '') {
            $stmtImg = $pdo->prepare('SELECT 1 FROM producto_imagenes WHERE producto_id = ? AND imagen = ?');
            $stmtImg->execute([$productoId, $estiloImagen]);
            if (!$stmtImg->fetch() && $estiloImagen !== $productoFila['imagen']) {
                $estiloImagen = '';
            }
        }
        $estiloImagen = $estiloImagen !== '' ? $estiloImagen : null;

        $rutaImagenRef = null;

        if (!empty($_FILES['imagen_referencia']['name'])) {
            $archivo = $_FILES['imagen_referencia'];
            $extensionesValidas = ['jpg', 'jpeg', 'png', 'webp', 'jfif', 'gif'];
            $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

            if ($archivo['error'] === UPLOAD_ERR_OK && in_array($ext, $extensionesValidas, true) && $archivo['size'] <= 5 * 1024 * 1024) {
                $dirDestino = __DIR__ . '/../img/personalizaciones';
                if (!is_dir($dirDestino)) {
                    mkdir($dirDestino, 0755, true);
                }
                $nombreArchivo = 'ref-' . uniqid() . '.' . $ext;
                if (move_uploaded_file($archivo['tmp_name'], $dirDestino . '/' . $nombreArchivo)) {
                    $rutaImagenRef = 'img/personalizaciones/' . $nombreArchivo;
                }
            }
        }

        $stmt = $pdo->prepare(
            'INSERT INTO carrito (usuario_id, producto_id, cantidad, color, estilo_imagen, descripcion_personalizacion, imagen_referencia)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$usuario['id'], $productoId, $cantidad, $color, $estiloImagen, $descripcion, $rutaImagenRef]);
    }
    $sep = str_contains($redirect, '?') ? '&' : '?';
    header('Location: ../' . $redirect . $sep . 'msg=carrito');
    exit;
}

if ($accion === 'actualizar') {
    $carritoId = (int) ($_POST['carrito_id'] ?? 0);
    $cantidad = (int) ($_POST['cantidad'] ?? 1);
    if ($cantidad <= 0) {
        $stmt = $pdo->prepare('DELETE FROM carrito WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$carritoId, $usuario['id']]);
    } else {
        $stmt = $pdo->prepare('UPDATE carrito SET cantidad = ? WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$cantidad, $carritoId, $usuario['id']]);
    }
    header('Location: ../' . $redirect);
    exit;
}

if ($accion === 'eliminar') {
    $carritoId = (int) ($_POST['carrito_id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM carrito WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$carritoId, $usuario['id']]);
    header('Location: ../' . $redirect);
    exit;
}

header('Location: ../' . $redirect);
exit;
