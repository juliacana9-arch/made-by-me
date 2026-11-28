<?php
require_once __DIR__ . '/../includes/helpers.php';
$usuario = requiere_admin();

$filtro = $_GET['estado'] ?? '';
$estadosValidos = ['pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado'];

$sql = 'SELECT p.*, u.nombre AS cliente_nombre, u.correo AS cliente_correo
        FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id';
$params = [];
if (in_array($filtro, $estadosValidos, true)) {
    $sql .= ' WHERE p.estado = ?';
    $params[] = $filtro;
}
$sql .= ' ORDER BY p.creado_en DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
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
    'transferencia' => 'Transferencia',
    'contra_entrega' => 'Contra entrega',
    'tarjeta' => 'Tarjeta',
];
$estadoTexto = [
    'pendiente' => 'Pendiente',
    'confirmado' => 'Confirmado',
    'enviado' => 'Enviado',
    'entregado' => 'Entregado',
    'cancelado' => 'Cancelado',
];

$pageTitle = 'Panel de Pedidos | MADE BY ME';
$rutaBase = '../';
include __DIR__ . '/../includes/header.php';
?>

<section class="shop-hero">
  <div class="container">
    <p class="eyebrow">— Panel de Administración</p>
    <h1>Pedidos de la tienda</h1>
    <p class="lead">Confirma pagos y actualiza el estado de cada pedido.</p>
  </div>
</section>

<section class="shop">
  <div class="container">
    <div class="category-row-label">Filtrar por estado</div>
    <div class="hashtag-row admin-filter-row">
      <a href="pedidos.php" class="hashtag-pill <?= $filtro === '' ? 'is-active' : '' ?>">Todos</a>
      <?php foreach ($estadosValidos as $est): ?>
        <a href="pedidos.php?estado=<?= e($est) ?>" class="hashtag-pill <?= $filtro === $est ? 'is-active' : '' ?>"><?= e($estadoTexto[$est]) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($pedidos)): ?>
      <p>No hay pedidos con ese filtro.</p>
    <?php else: ?>
      <div class="admin-order-list">
        <?php foreach ($pedidos as $pedido): ?>
          <div class="admin-order-card">
            <div class="admin-order-head">
              <div>
                <strong>Pedido #<?= (int) $pedido['id'] ?></strong>
                <span class="order-date"><?= date('d/m/Y H:i', strtotime($pedido['creado_en'])) ?></span>
              </div>
              <span class="order-status order-status-<?= e($pedido['estado']) ?>"><?= e($estadoTexto[$pedido['estado']] ?? $pedido['estado']) ?></span>
            </div>

            <div class="admin-order-body">
              <div>
                <p class="admin-order-label">Cliente</p>
                <p><?= e($pedido['cliente_nombre']) ?><br><span class="order-date"><?= e($pedido['cliente_correo']) ?></span></p>
              </div>
              <div>
                <p class="admin-order-label">Envío</p>
                <p><?= e($pedido['nombre_envio']) ?><br><span class="order-date"><?= e($pedido['direccion_envio']) ?> · <?= e($pedido['telefono_envio']) ?></span></p>
              </div>
              <div>
                <p class="admin-order-label">Pago</p>
                <p><?= e($metodoTexto[$pedido['metodo_pago']] ?? $pedido['metodo_pago']) ?><?= $pedido['tarjeta_ultimos4'] ? ' •••• ' . e($pedido['tarjeta_ultimos4']) : '' ?></p>
              </div>
              <div>
                <p class="admin-order-label">Total</p>
                <p class="order-total"><?= precio((float) $pedido['total']) ?></p>
              </div>
            </div>

            <ul class="admin-order-items">
              <?php foreach ($itemsPorPedido[$pedido['id']] ?? [] as $it): ?>
                <?php $tienePersonalizacion = $it['color'] || $it['estilo_imagen'] || $it['descripcion_personalizacion'] || $it['imagen_referencia']; ?>
                <li class="admin-order-item">
                  <details>
                    <summary>
                      <img src="../<?= e($it['estilo_imagen'] ?: ($it['producto_imagen'] ?? 'img/logo.png')) ?>" alt="" class="admin-order-item-thumb-img">
                      <span class="admin-order-item-summary-text">
                        <?= (int) $it['cantidad'] ?>× <?= e($it['nombre_producto']) ?>
                        <?php if ($it['color']): ?> · <?= e($it['color']) ?><?php endif; ?>
                      </span>
                      <?php if ($tienePersonalizacion): ?><span class="admin-order-item-flag">Personalizado</span><?php endif; ?>
                    </summary>
                    <div class="admin-order-item-details">
                      <?php if ($it['color']): ?><p><strong>Color:</strong> <?= e($it['color']) ?></p><?php endif; ?>
                      <?php if ($it['estilo_imagen']): ?>
                        <p class="admin-order-item-ref-label"><strong>Diseño elegido:</strong></p>
                        <a href="../<?= e($it['estilo_imagen']) ?>" target="_blank">
                          <img src="../<?= e($it['estilo_imagen']) ?>" alt="Diseño elegido" class="admin-order-item-ref-img">
                        </a>
                      <?php endif; ?>
                      <?php if ($it['descripcion_personalizacion']): ?>
                        <p><strong>Personalización:</strong> <?= e($it['descripcion_personalizacion']) ?></p>
                      <?php endif; ?>
                      <?php if ($it['imagen_referencia']): ?>
                        <p class="admin-order-item-ref-label"><strong>IMG Referencia:</strong></p>
                        <a href="../<?= e($it['imagen_referencia']) ?>" target="_blank">
                          <img src="../<?= e($it['imagen_referencia']) ?>" alt="IMG Referencia" class="admin-order-item-ref-img">
                        </a>
                      <?php endif; ?>
                      <?php if (!$tienePersonalizacion): ?>
                        <p class="admin-order-item-empty">Sin personalización adicional para este artículo.</p>
                      <?php endif; ?>
                    </div>
                  </details>
                </li>
              <?php endforeach; ?>
            </ul>

            <?php if ($pedido['notas']): ?>
              <p class="admin-order-notes"><strong>Notas:</strong> <?= e($pedido['notas']) ?></p>
            <?php endif; ?>

            <form method="post" action="actions/actualizar_estado.php" class="admin-order-actions">
              <input type="hidden" name="pedido_id" value="<?= (int) $pedido['id'] ?>">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="filtro" value="<?= e($filtro) ?>">
              <select name="estado">
                <?php foreach ($estadosValidos as $est): ?>
                  <option value="<?= e($est) ?>" <?= $pedido['estado'] === $est ? 'selected' : '' ?>><?= e($estadoTexto[$est]) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
              <a href="../factura.php?id=<?= (int) $pedido['id'] ?>" class="link-arrow" target="_blank">Ver factura <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
