<?php
require_once __DIR__ . '/includes/helpers.php';
$usuario = requiere_sesion('login.php');

$pedidoId = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?');
$stmt->execute([$pedidoId, $usuario['id']]);
$pedido = $stmt->fetch();

if (!$pedido) {
    header('Location: mi-cuenta.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM pedido_items WHERE pedido_id = ?');
$stmt->execute([$pedidoId]);
$items = $stmt->fetchAll();

$metodoTexto = [
    'transferencia' => 'Transferencia bancaria',
    'contra_entrega' => 'Pago contra entrega',
    'tarjeta' => 'Tarjeta' . (!empty($pedido['tarjeta_marca']) ? ' ' . $pedido['tarjeta_marca'] . ' •••• ' . $pedido['tarjeta_ultimos4'] : ''),
];

$esPagoInmediato = $pedido['metodo_pago'] === 'tarjeta';
$mensajeWa = "Hola, acabo de confirmar el pedido #{$pedido['id']} en MADE BY ME por " . precio((float) $pedido['total']) . ". Método de pago: " . $metodoTexto[$pedido['metodo_pago']];

$pageTitle = 'Pedido Confirmado | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="auth-page">
  <div class="container auth-wrap">
    <div class="modal modal-static modal-wide modal-confirm">
      <svg class="wave-decor wave-decor-confirm" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>
      <svg class="wave-decor wave-decor-confirm wave-decor-confirm-2" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>

      <div class="modal-confirm-content">
        <div class="order-confirm-icon"><svg class="icon"><use href="#icon-check"/></svg></div>
        <h3>¡Gracias por tu pedido, <?= e(explode(' ', $usuario['nombre'])[0]) ?>!</h3>
        <?php if ($esPagoInmediato): ?>
          <p class="modal-subtitle">Tu pago fue procesado y tu pedido <strong>#<?= (int) $pedido['id'] ?></strong> quedó confirmado. Ya estamos preparando tu pedido.</p>
        <?php else: ?>
          <p class="modal-subtitle">Tu pedido <strong>#<?= (int) $pedido['id'] ?></strong> fue registrado y quedará confirmado en cuanto validemos tu pago.</p>
        <?php endif; ?>

        <?php if ($pedido['factura_enviada']): ?>
          <p class="shop-toast"><svg class="icon icon-sm"><use href="#icon-check"/></svg> Te enviamos la factura a <?= e($pedido['correo_envio'] ?? $usuario['correo']) ?></p>
        <?php endif; ?>

        <div class="order-summary-box">
          <?php foreach ($items as $it): ?>
            <div class="cart-summary-row">
              <span><?= (int) $it['cantidad'] ?>× <?= e($it['nombre_producto']) ?></span>
              <span><?= precio((float) $it['precio_unitario'] * $it['cantidad']) ?></span>
            </div>
          <?php endforeach; ?>
          <div class="cart-summary-row"><span>Envío</span><span class="cart-free">Gratis</span></div>
          <div class="cart-summary-row cart-summary-total"><span>Total</span><span><?= precio((float) $pedido['total']) ?></span></div>
          <div class="cart-summary-row"><span>Método de pago</span><span><?= e($metodoTexto[$pedido['metodo_pago']]) ?></span></div>
          <div class="cart-summary-row"><span>Envío a</span><span><?= e($pedido['direccion_envio']) ?></span></div>
        </div>

        <a href="factura.php?id=<?= (int) $pedido['id'] ?>" class="btn btn-primary form-submit">
          <svg class="icon icon-sm"><use href="#icon-package"/></svg> Ver Factura
        </a>
        <?php if (!$esPagoInmediato): ?>
          <a href="https://wa.me/50200000000?text=<?= urlencode($mensajeWa) ?>" target="_blank" rel="noopener" class="link-arrow cart-continue">
            <svg class="icon icon-sm"><use href="#icon-whatsapp"/></svg> Avisar por WhatsApp (opcional)
          </a>
        <?php endif; ?>
        <a href="tienda.php" class="link-arrow cart-continue">Seguir comprando <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
