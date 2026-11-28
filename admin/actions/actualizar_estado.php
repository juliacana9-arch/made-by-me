<?php
require_once __DIR__ . '/../../includes/helpers.php';
requiere_admin();

$filtro = $_POST['filtro'] ?? '';
$destino = '../pedidos.php' . ($filtro !== '' ? '?estado=' . urlencode($filtro) : '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido($_POST['csrf'] ?? null)) {
    header('Location: ' . $destino);
    exit;
}

$pedidoId = (int) ($_POST['pedido_id'] ?? 0);
$estado = $_POST['estado'] ?? '';
$estadosValidos = ['pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado'];

if ($pedidoId > 0 && in_array($estado, $estadosValidos, true)) {
    $stmt = $pdo->prepare('UPDATE pedidos SET estado = ? WHERE id = ?');
    $stmt->execute([$estado, $pedidoId]);
}

header('Location: ' . $destino);
exit;
