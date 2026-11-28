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

$productoId = (int) ($_POST['producto_id'] ?? 0);

if ($productoId > 0) {
    $stmt = $pdo->prepare('SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ?');
    $stmt->execute([$usuario['id'], $productoId]);
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare('DELETE FROM favoritos WHERE usuario_id = ? AND producto_id = ?');
        $stmt->execute([$usuario['id'], $productoId]);
    } else {
        $stmt = $pdo->prepare('INSERT IGNORE INTO favoritos (usuario_id, producto_id) VALUES (?, ?)');
        $stmt->execute([$usuario['id'], $productoId]);
    }
}

$sep = str_contains($redirect, '?') ? '&' : '?';
header('Location: ../' . $redirect . $sep . 'msg=favorito');
exit;
