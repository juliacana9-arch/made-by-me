<?php
require_once __DIR__ . '/includes/helpers.php';
$usuario = requiere_sesion('login.php');

$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY creado_en DESC');
$stmt->execute([$usuario['id']]);
$pedidos = $stmt->fetchAll();

$itemsPorPedido = [];
if ($pedidos) {
    $ids = array_column($pedidos, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmtItems = $pdo->prepare(
        "SELECT pi.*, p.imagen AS producto_imagen FROM pedido_items pi
         LEFT JOIN productos p ON p.id = pi.producto_id
         WHERE pi.pedido_id IN ($placeholders)"
    );
    $stmtItems->execute($ids);
    foreach ($stmtItems->fetchAll() as $item) {
        $itemsPorPedido[$item['pedido_id']][] = $item;
    }
}

$metodoTexto = [
    'transferencia' => 'Transferencia bancaria',
    'contra_entrega' => 'Pago contra entrega',
    'tarjeta' => 'Tarjeta',
];
$estadoTexto = [
    'pendiente' => 'Pendiente',
    'confirmado' => 'Confirmado',
    'enviado' => 'Enviado',
    'entregado' => 'Entregado',
    'cancelado' => 'Cancelado',
];

$pageTitle = 'Mi Cuenta | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="shop-hero">
  <div class="container">
    <p class="eyebrow">— Mi Cuenta</p>
    <h1>Hola, <?= e(explode(' ', $usuario['nombre'])[0]) ?></h1>
    <p class="lead"><?= e($usuario['correo']) ?></p>
  </div>
</section>

<section class="shop">
  <div class="container">
    <h3 class="checkout-section-title">Mis pedidos</h3>

    <?php if (empty($pedidos)): ?>
      <p>Todavía no tienes pedidos. <a href="tienda.php" class="link-arrow">Ir a la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a></p>
    <?php else: ?>
      <div class="order-list">
        <?php foreach ($pedidos as $pedido): ?>
          <div class="order-card">
            <div class="order-card-head">
              <div>
                <strong>Pedido #<?= (int) $pedido['id'] ?></strong>
                <span class="order-date"><?= date('d/m/Y', strtotime($pedido['creado_en'])) ?> · <?= date('H:i', strtotime($pedido['creado_en'])) ?></span>
              </div>
              <span class="order-status order-status-<?= e($pedido['estado']) ?>"><?= e($estadoTexto[$pedido['estado']] ?? $pedido['estado']) ?></span>
              <span><?= e($metodoTexto[$pedido['metodo_pago']] ?? $pedido['metodo_pago']) ?><?= $pedido['tarjeta_ultimos4'] ? ' •••• ' . e($pedido['tarjeta_ultimos4']) : '' ?></span>
              <span class="order-total"><?= precio((float) $pedido['total']) ?></span>
              <a href="factura.php?id=<?= (int) $pedido['id'] ?>" class="link-arrow order-invoice-link">Factura <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
            </div>
            <ul class="order-card-items">
              <?php foreach ($itemsPorPedido[$pedido['id']] ?? [] as $it): ?>
                <li class="order-card-item">
                  <img src="<?= e($it['estilo_imagen'] ?: ($it['producto_imagen'] ?? 'img/logo.png')) ?>" alt="" class="order-card-item-thumb">
                  <div class="order-card-item-info">
                    <p class="order-card-item-name">
                      <?= (int) $it['cantidad'] ?>× <?= e($it['nombre_producto']) ?>
                      <?php if ($it['color']): ?><span class="order-card-item-color">Color: <?= e($it['color']) ?></span><?php endif; ?>
                    </p>
                    <?php if ($it['descripcion_personalizacion']): ?>
                      <p class="order-card-item-custom">"<?= e($it['descripcion_personalizacion']) ?>"</p>
                    <?php endif; ?>
                    <?php if ($it['imagen_referencia']): ?>
                      <a href="<?= e($it['imagen_referencia']) ?>" target="_blank" class="order-card-item-ref">
                        <span class="order-card-item-ref-label">IMG Referencia</span>
                        <img src="<?= e($it['imagen_referencia']) ?>" alt="IMG Referencia">
                      </a>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
