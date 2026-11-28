<?php
require_once __DIR__ . '/../../includes/helpers.php';
requiere_admin();

// Fotos originales del sitio que nunca deben borrarse, aunque un producto
// que las use sea eliminado (se reutilizan en otras partes del sitio).
$imagenesProtegidas = [
    'img/catalog-pillows.jpg', 'img/catalog-sabanas.jpg', 'img/catalog-cobijas.jpg', 'img/catalog-bebe.jpg',
    'img/about-embroidery.jpg', 'img/about-serigrafia.jpg', 'img/hero-embroidery.jpg',
    'img/merch-bolsa.jpg', 'img/merch-camisetas.jpg', 'img/merch-taza-blanca.jpg', 'img/merch-tazas.jpg', 'img/merch-termos.jpg',
    'img/logo.png',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valido($_POST['csrf'] ?? null)) {
    $productoId = (int) ($_POST['producto_id'] ?? 0);
    if ($productoId > 0) {
        $stmt = $pdo->prepare('SELECT imagen FROM productos WHERE id = ?');
        $stmt->execute([$productoId]);
        $imagen = $stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT imagen FROM producto_imagenes WHERE producto_id = ?');
        $stmt->execute([$productoId]);
        $imagenesGaleria = array_column($stmt->fetchAll(), 'imagen');

        $pdo->prepare('DELETE FROM productos WHERE id = ?')->execute([$productoId]);

        $rutaImgDir = realpath(__DIR__ . '/../../img');
        foreach (array_merge([$imagen], $imagenesGaleria) as $rutaRelativa) {
            if (!$rutaRelativa || in_array($rutaRelativa, $imagenesProtegidas, true)) continue;
            $rutaArchivo = realpath(__DIR__ . '/../../' . $rutaRelativa);
            if ($rutaArchivo && $rutaImgDir && str_starts_with($rutaArchivo, $rutaImgDir) && is_file($rutaArchivo)) {
                @unlink($rutaArchivo);
            }
        }
    }
}

header('Location: ../productos.php?msg=eliminado');
exit;
