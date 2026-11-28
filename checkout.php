<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/factura.php';
$usuario = requiere_sesion('login.php');
if (es_admin()) { header('Location: admin/productos.php'); exit; }

$stmt = $pdo->prepare(
    'SELECT c.producto_id, c.cantidad, c.color, c.estilo_imagen, c.descripcion_personalizacion, c.imagen_referencia, p.nombre, p.precio, p.imagen
     FROM carrito c JOIN productos p ON p.id = c.producto_id
     WHERE c.usuario_id = ?'
);
$stmt->execute([$usuario['id']]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header('Location: carrito.php');
    exit;
}

$subtotal = 0;
foreach ($items as $it) {
    $subtotal += $it['precio'] * $it['cantidad'];
}

$error = '';
$valores = [
    'nombre' => $usuario['nombre'],
    'telefono' => $usuario['telefono'] ?? '',
    'direccion' => $usuario['direccion'] ?? '',
    'metodo_pago' => 'transferencia',
    'notas' => '',
    'tarjeta_nombre' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido($_POST['csrf'] ?? null)) {
        $error = 'Tu sesión expiró, intenta de nuevo.';
    } else {
        $valores['nombre'] = trim($_POST['nombre'] ?? '');
        $valores['telefono'] = trim($_POST['telefono'] ?? '');
        $valores['direccion'] = trim($_POST['direccion'] ?? '');
        $valores['metodo_pago'] = $_POST['metodo_pago'] ?? '';
        $valores['notas'] = trim($_POST['notas'] ?? '');

        $metodosValidos = ['transferencia', 'tarjeta', 'contra_entrega'];
        $tarjetaUltimos4 = null;
        $tarjetaMarca = null;

        if ($valores['nombre'] === '' || $valores['telefono'] === '' || $valores['direccion'] === '') {
            $error = 'Completa nombre, teléfono y dirección de envío.';
        } elseif (!in_array($valores['metodo_pago'], $metodosValidos, true)) {
            $error = 'Selecciona un método de pago válido.';
        } elseif ($valores['metodo_pago'] === 'tarjeta') {
            $valores['tarjeta_nombre'] = trim($_POST['tarjeta_nombre'] ?? '');
            $numeroTarjeta = preg_replace('/\D/', '', $_POST['tarjeta_numero'] ?? '');
            $vencimiento = trim($_POST['tarjeta_vencimiento'] ?? '');
            $cvv = trim($_POST['tarjeta_cvv'] ?? '');

            if ($valores['tarjeta_nombre'] === '' || $numeroTarjeta === '' || $vencimiento === '' || $cvv === '') {
                $error = 'Completa todos los datos de la tarjeta.';
            } elseif (strlen($numeroTarjeta) < 13 || strlen($numeroTarjeta) > 19 || !tarjeta_valida_luhn($numeroTarjeta)) {
                $error = 'El número de tarjeta no es válido.';
            } elseif (!preg_match('/^(0[1-9]|1[0-2])\/?([0-9]{2})$/', $vencimiento, $m)) {
                $error = 'La fecha de vencimiento debe tener el formato MM/AA.';
            } elseif (!preg_match('/^\d{3,4}$/', $cvv)) {
                $error = 'El código de seguridad (CVV) no es válido.';
            } else {
                $mes = (int) $m[1];
                $anio = 2000 + (int) $m[2];
                $venceFin = mktime(23, 59, 59, $mes + 1, 0, $anio);
                if ($venceFin < time()) {
                    $error = 'La tarjeta está vencida.';
                } else {
                    $tarjetaMarca = tarjeta_marca($numeroTarjeta);
                    $tarjetaUltimos4 = substr($numeroTarjeta, -4);
                }
            }
            // Los datos completos de la tarjeta nunca se guardan ni se registran:
            // solo conservamos la marca y los últimos 4 dígitos para el recibo.
            unset($numeroTarjeta, $cvv);
        }

        if (!$error) {
            $pdo->beginTransaction();
            try {
                $estadoInicial = $valores['metodo_pago'] === 'tarjeta' ? 'confirmado' : 'pendiente';
                $stmt = $pdo->prepare(
                    'INSERT INTO pedidos (usuario_id, total, metodo_pago, tarjeta_ultimos4, tarjeta_marca, estado, nombre_envio, telefono_envio, correo_envio, direccion_envio, notas)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $usuario['id'], $subtotal, $valores['metodo_pago'], $tarjetaUltimos4, $tarjetaMarca, $estadoInicial,
                    $valores['nombre'], $valores['telefono'], $usuario['correo'], $valores['direccion'], $valores['notas'] ?: null,
                ]);
                $pedidoId = (int) $pdo->lastInsertId();

                $stmtItem = $pdo->prepare(
                    'INSERT INTO pedido_items (pedido_id, producto_id, nombre_producto, cantidad, color, estilo_imagen, descripcion_personalizacion, imagen_referencia, precio_unitario) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                foreach ($items as $it) {
                    $stmtItem->execute([
                        $pedidoId, $it['producto_id'], $it['nombre'], $it['cantidad'],
                        $it['color'], $it['estilo_imagen'], $it['descripcion_personalizacion'], $it['imagen_referencia'], $it['precio'],
                    ]);
                }

                $pdo->prepare('DELETE FROM carrito WHERE usuario_id = ?')->execute([$usuario['id']]);
                $pdo->commit();

                $pedidoParaFactura = [
                    'id' => $pedidoId,
                    'total' => $subtotal,
                    'metodo_pago' => $valores['metodo_pago'],
                    'tarjeta_marca' => $tarjetaMarca,
                    'tarjeta_ultimos4' => $tarjetaUltimos4,
                    'nombre_envio' => $valores['nombre'],
                    'telefono_envio' => $valores['telefono'],
                    'direccion_envio' => $valores['direccion'],
                    'creado_en' => date('Y-m-d H:i:s'),
                ];
                $itemsFactura = array_map(fn($it) => [
                    'nombre_producto' => $it['nombre'],
                    'cantidad' => $it['cantidad'],
                    'precio_unitario' => $it['precio'],
                    'color' => $it['color'],
                    'descripcion_personalizacion' => $it['descripcion_personalizacion'],
                ], $items);
                $enviado = enviar_factura_correo($usuario['correo'], $usuario['nombre'], $pedidoParaFactura, $itemsFactura);
                if ($enviado) {
                    $pdo->prepare('UPDATE pedidos SET factura_enviada = 1 WHERE id = ?')->execute([$pedidoId]);
                }

                header('Location: pedido-confirmado.php?id=' . $pedidoId);
                exit;
            } catch (Exception $ex) {
                $pdo->rollBack();
                $error = 'No pudimos procesar tu pedido. Intenta de nuevo.';
            }
        }
    }
}

$pageTitle = 'Checkout | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="shop-hero">
  <div class="container">
    <p class="eyebrow">— Checkout</p>
    <h1>Finaliza tu pedido</h1>
  </div>
</section>

<section class="shop">
  <div class="container">
    <?php if ($error): ?><p class="form-error"><?= e($error) ?></p><?php endif; ?>

    <form method="post" action="checkout.php" class="cart-layout">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

      <div class="checkout-form">
        <h3 class="checkout-section-title">Datos de envío</h3>
        <p class="checkout-shipping-note"><svg class="icon icon-sm"><use href="#icon-truck"/></svg> Envío gratis en todo el pedido.</p>

        <label class="form-group">
          <span>Nombre completo</span>
          <input type="text" name="nombre" required value="<?= e($valores['nombre']) ?>">
        </label>
        <div class="form-row">
          <label class="form-group">
            <span>Teléfono</span>
            <input type="tel" name="telefono" required value="<?= e($valores['telefono']) ?>">
          </label>
          <label class="form-group">
            <span>Dirección de entrega</span>
            <input type="text" name="direccion" required value="<?= e($valores['direccion']) ?>">
          </label>
        </div>
        <label class="form-group">
          <span>Notas del pedido (opcional)</span>
          <textarea name="notas" rows="2" placeholder="Referencias, colores, nombres a personalizar..."><?= e($valores['notas']) ?></textarea>
        </label>

        <h3 class="checkout-section-title">Método de pago</h3>
        <div class="payment-options" id="paymentOptions">
          <label class="payment-option">
            <input type="radio" name="metodo_pago" value="transferencia" <?= $valores['metodo_pago'] === 'transferencia' ? 'checked' : '' ?>>
            <span class="payment-option-head"><svg class="icon icon-sm"><use href="#icon-bank"/></svg> Transferencia bancaria</span>
            <span class="payment-option-detail">Te enviamos los datos de la cuenta por WhatsApp al confirmar tu pedido.</span>
          </label>
          <label class="payment-option">
            <input type="radio" name="metodo_pago" value="contra_entrega" <?= $valores['metodo_pago'] === 'contra_entrega' ? 'checked' : '' ?>>
            <span class="payment-option-head"><svg class="icon icon-sm"><use href="#icon-box"/></svg> Pago contra entrega</span>
            <span class="payment-option-detail">Pagas en efectivo cuando recibas tu pedido.</span>
          </label>
          <label class="payment-option">
            <input type="radio" name="metodo_pago" value="tarjeta" <?= $valores['metodo_pago'] === 'tarjeta' ? 'checked' : '' ?>>
            <span class="payment-option-head"><svg class="icon icon-sm"><use href="#icon-card"/></svg> Tarjeta de crédito o débito</span>
            <span class="payment-option-detail">Paga directo aquí, de forma segura.</span>
          </label>
        </div>

        <div class="card-fields" id="cardFields" hidden>
          <label class="form-group">
            <span>Nombre en la tarjeta</span>
            <input type="text" name="tarjeta_nombre" placeholder="Como aparece en la tarjeta" value="<?= e($valores['tarjeta_nombre']) ?>">
          </label>
          <label class="form-group">
            <span>Número de tarjeta</span>
            <input type="text" name="tarjeta_numero" inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" autocomplete="cc-number">
          </label>
          <div class="form-row">
            <label class="form-group">
              <span>Vencimiento (MM/AA)</span>
              <input type="text" name="tarjeta_vencimiento" placeholder="MM/AA" maxlength="5" autocomplete="cc-exp">
            </label>
            <label class="form-group">
              <span>CVV</span>
              <input type="text" name="tarjeta_cvv" inputmode="numeric" maxlength="4" placeholder="123" autocomplete="cc-csc">
            </label>
          </div>
          <p class="card-secure-note"><svg class="icon icon-sm"><use href="#icon-check"/></svg> Tus datos de tarjeta no se almacenan; solo guardamos los últimos 4 dígitos como referencia de tu recibo.</p>
        </div>
      </div>

      <aside class="cart-summary">
        <h3>Tu pedido</h3>
        <?php foreach ($items as $it): ?>
          <div class="cart-summary-row">
            <span><?= (int) $it['cantidad'] ?>× <?= e($it['nombre']) ?></span>
            <span><?= precio((float) $it['precio'] * $it['cantidad']) ?></span>
          </div>
        <?php endforeach; ?>
        <div class="cart-summary-row"><span>Subtotal</span><span><?= precio($subtotal) ?></span></div>
        <div class="cart-summary-row"><span>Envío</span><span class="cart-free">Gratis</span></div>
        <div class="cart-summary-row cart-summary-total"><span>Total</span><span><?= precio($subtotal) ?></span></div>
        <button type="submit" class="btn btn-primary form-submit">Confirmar Pedido</button>
        <p class="form-note">Te enviaremos la factura a <?= e($usuario['correo']) ?></p>
      </aside>
    </form>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
