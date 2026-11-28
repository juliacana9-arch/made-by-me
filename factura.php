<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/factura.php';
$usuario = requiere_sesion('login.php');

$pedidoId = (int) ($_GET['id'] ?? 0);
if (es_admin()) {
    $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ?');
    $stmt->execute([$pedidoId]);
} else {
    $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$pedidoId, $usuario['id']]);
}
$pedido = $stmt->fetch();

if (!$pedido) {
    header('Location: mi-cuenta.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM pedido_items WHERE pedido_id = ?');
$stmt->execute([$pedidoId]);
$items = $stmt->fetchAll();

$pageTitle = 'Factura #' . $pedidoId . ' | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="auth-page">
  <div class="container">
    <div class="invoice-wrap">
      <?= generar_factura_html($pedido, $items, $pedido['nombre_envio'] ?? null) ?>
      <div class="invoice-actions">
        <button type="button" onclick="window.print()" class="btn btn-primary">Imprimir / Guardar PDF</button>
        <a href="mi-cuenta.php" class="link-arrow">Volver a Mi Cuenta <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
