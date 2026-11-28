<?php

function generar_factura_html(array $pedido, array $items, ?string $nombreCliente = null): string {
    $metodoTexto = [
        'transferencia' => 'Transferencia bancaria',
        'contra_entrega' => 'Pago contra entrega',
        'tarjeta' => 'Tarjeta' . (!empty($pedido['tarjeta_marca']) ? ' ' . $pedido['tarjeta_marca'] . ' terminada en ' . $pedido['tarjeta_ultimos4'] : ''),
    ];

    $filas = '';
    $totalItems = count($items);
    foreach ($items as $i => $it) {
        $lineaTotal = number_format($it['precio_unitario'] * $it['cantidad'], 2);
        $fondoFila = $i % 2 === 0 ? '#ffffff' : '#faf7f5';
        $bordeFila = $i === $totalItems - 1 ? 'none' : '1px solid #f0e8ee';

        $nombreCelda = '<span style="font-weight:600;color:#1d2334;">' . htmlspecialchars($it['nombre_producto']) . '</span>';
        if (!empty($it['color'])) {
            $nombreCelda .= '<br><span style="display:inline-block;margin-top:4px;background:#efe6ec;color:#451f4a;font-size:11px;font-weight:600;padding:2px 9px;border-radius:999px;">Color: ' . htmlspecialchars($it['color']) . '</span>';
        }
        if (!empty($it['descripcion_personalizacion'])) {
            $nombreCelda .= '<br><span style="color:#6b7280;font-size:12px;font-style:italic;">"' . htmlspecialchars($it['descripcion_personalizacion']) . '"</span>';
        }
        $filas .= '<tr style="background:' . $fondoFila . ';">'
            . '<td style="padding:12px;border-bottom:' . $bordeFila . ';">' . $nombreCelda . '</td>'
            . '<td style="padding:12px;border-bottom:' . $bordeFila . ';text-align:center;color:#3a3f52;">' . (int) $it['cantidad'] . '</td>'
            . '<td style="padding:12px;border-bottom:' . $bordeFila . ';text-align:right;color:#3a3f52;">Q' . number_format($it['precio_unitario'], 2) . '</td>'
            . '<td style="padding:12px;border-bottom:' . $bordeFila . ';text-align:right;font-weight:600;color:#1d2334;">Q' . $lineaTotal . '</td>'
            . '</tr>';
    }

    $total = number_format((float) $pedido['total'], 2);
    $fecha = date('d/m/Y \a \l\a\s H:i', strtotime($pedido['creado_en'] ?? 'now'));
    $metodo = $metodoTexto[$pedido['metodo_pago']] ?? $pedido['metodo_pago'];
    $saludo = '¡Gracias por tu compra' . ($nombreCliente ? ', ' . htmlspecialchars(explode(' ', trim($nombreCliente))[0]) : '') . '!';

    return '
    <div style="font-family:Arial,Helvetica,sans-serif;max-width:600px;margin:0 auto;color:#1d2334;background:#f8f5f3;padding:24px 0;">
      <div style="background:#451f4a;padding:34px 32px 42px;border-radius:14px 14px 0 0;text-align:center;">
        <div style="width:54px;height:54px;line-height:54px;border-radius:50%;background:rgba(255,255,255,.12);display:inline-block;color:#92c020;font-size:26px;font-weight:bold;margin-bottom:14px;">&#10003;</div>
        <div style="color:#92c020;font-size:22px;font-weight:bold;letter-spacing:.4px;">MADE BY ME</div>
        <div style="color:#f8f5f3;font-size:12px;opacity:.85;margin-top:3px;">Hazlo único, hazlo tuyo</div>
      </div>

      <div style="background:#ffffff;">
        <div style="height:6px;background:#92c020;"></div>

        <div style="padding:32px 32px 8px;">
          <h2 style="margin:0 0 4px;font-size:21px;color:#1d2334;">' . $saludo . '</h2>
          <p style="color:#8a8f9c;margin:0 0 24px;font-size:13px;">Pedido <strong style="color:#451f4a;">#' . (int) $pedido['id'] . '</strong> &middot; ' . $fecha . '</p>

          <table cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;border-radius:10px;overflow:hidden;border:1px solid #f0e8ee;">
            <thead>
              <tr style="background:#efe6ec;">
                <th style="text-align:left;padding:11px 12px;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#451f4a;">Producto</th>
                <th style="text-align:center;padding:11px 12px;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#451f4a;">Cant.</th>
                <th style="text-align:right;padding:11px 12px;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#451f4a;">Precio</th>
                <th style="text-align:right;padding:11px 12px;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#451f4a;">Subtotal</th>
              </tr>
            </thead>
            <tbody>' . $filas . '</tbody>
          </table>

          <div style="background:#f8f5f3;border-radius:10px;padding:16px 20px;margin-top:18px;">
            <table style="width:100%;font-size:14px;">
              <tr><td style="padding:3px 0;color:#3a3f52;">Envío</td><td style="padding:3px 0;text-align:right;color:#6b8a1c;font-weight:bold;">Gratis</td></tr>
              <tr><td style="padding:10px 0 0;font-weight:bold;font-size:18px;border-top:1px solid #e5dde3;">Total</td><td style="padding:10px 0 0;text-align:right;font-weight:bold;font-size:18px;color:#451f4a;border-top:1px solid #e5dde3;">Q' . $total . '</td></tr>
            </table>
          </div>

          <div style="margin-top:22px;padding:18px 20px;border:1px solid #f0e8ee;border-radius:10px;">
            <p style="font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#6b8a1c;font-weight:bold;margin:0 0 12px;">Detalles del pedido</p>
            <p style="font-size:13px;color:#3a3f52;margin:5px 0;"><strong style="color:#1d2334;">Pago:</strong> ' . htmlspecialchars($metodo) . '</p>
            <p style="font-size:13px;color:#3a3f52;margin:5px 0;"><strong style="color:#1d2334;">Enviar a:</strong> ' . htmlspecialchars($pedido['nombre_envio']) . ', ' . htmlspecialchars($pedido['direccion_envio']) . '</p>
            <p style="font-size:13px;color:#3a3f52;margin:5px 0;"><strong style="color:#1d2334;">Teléfono:</strong> ' . htmlspecialchars($pedido['telefono_envio']) . '</p>
          </div>

          <p style="font-size:12px;color:#a3a8b3;text-align:center;margin:26px 0 4px;line-height:1.6;">Gracias por confiar en MADE BY ME.<br>¿Dudas sobre tu pedido? Escríbenos por WhatsApp.</p>
        </div>
      </div>

      <div style="text-align:center;padding:18px;font-size:11px;color:#a3a8b3;">MADE BY ME &middot; Ciudad de Guatemala, Guatemala</div>
    </div>';
}

function enviar_factura_correo(string $correoDestino, string $nombreDestino, array $pedido, array $items): bool {
    $asunto = 'Tu factura de MADE BY ME - Pedido #' . (int) $pedido['id'];
    $cuerpo = generar_factura_html($pedido, $items, $nombreDestino);

    $configPath = __DIR__ . '/../config/mail_config.php';
    $config = file_exists($configPath) ? require $configPath : null;

    if ($config && !empty($config['habilitado'])) {
        require_once __DIR__ . '/PHPMailer/src/Exception.php';
        require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
        require_once __DIR__ . '/PHPMailer/src/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['usuario'];
            $mail->Password = $config['password'];
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $config['puerto'];
            $mail->CharSet = 'UTF-8';

            $mail->setFrom($config['usuario'], $config['nombre_remitente'] ?? 'MADE BY ME');
            $mail->addAddress($correoDestino, $nombreDestino);
            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body = $cuerpo;

            return $mail->send();
        } catch (Exception $e) {
            return false;
        }
    }

    // Config de correo no habilitada todavía: ver config/mail_config.php
    // e includes/README-correo.txt para activar el envío real.
    return false;
}
