<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function usuario_actual(): ?array {
    if (empty($_SESSION['usuario_id'])) {
        return null;
    }
    global $pdo;
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $stmt = $pdo->prepare('SELECT id, nombre, correo, telefono, direccion, es_admin FROM usuarios WHERE id = ?');
    $stmt->execute([$_SESSION['usuario_id']]);
    $cache = $stmt->fetch() ?: null;
    return $cache;
}

function es_admin(): bool {
    $usuario = usuario_actual();
    return $usuario && !empty($usuario['es_admin']);
}

// Calcula cuántos niveles de carpeta hay entre el script actual y la raíz
// del sitio, para que los redirect() funcionen sin importar desde qué
// subcarpeta (ej. admin/) se llame a estas funciones.
function ruta_raiz(): string {
    $raiz = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $actualFile = $_SERVER['SCRIPT_FILENAME'] ?? '';
    $actual = $actualFile ? str_replace('\\', '/', dirname(realpath($actualFile) ?: $actualFile)) : $raiz;
    if ($actual === $raiz || $raiz === false) {
        return '';
    }
    $rel = ltrim(substr($actual, strlen($raiz)), '/');
    $niveles = $rel === '' ? 0 : count(explode('/', $rel));
    return str_repeat('../', $niveles);
}

function requiere_admin(): array {
    $usuario = requiere_sesion(ruta_raiz() . 'login.php');
    if (empty($usuario['es_admin'])) {
        header('Location: ' . ruta_raiz() . 'mi-cuenta.php');
        exit;
    }
    return $usuario;
}

function requiere_sesion(?string $redirigirA = null): array {
    $raizPrefijo = ruta_raiz();
    $redirigirA = $redirigirA ?? ($raizPrefijo . 'login.php');
    $usuario = usuario_actual();
    if (!$usuario) {
        $destino = ($raizPrefijo !== '' ? 'admin/' : '') . basename($_SERVER['PHP_SELF']);
        if (!empty($_SERVER['QUERY_STRING'])) {
            $destino .= '?' . $_SERVER['QUERY_STRING'];
        }
        header('Location: ' . $redirigirA . '?next=' . urlencode($destino));
        exit;
    }
    return $usuario;
}

function precio(float $valor): string {
    return 'Q' . number_format($valor, 2);
}

function contar_carrito(): int {
    $usuario = usuario_actual();
    if (!$usuario) {
        return 0;
    }
    global $pdo;
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(cantidad),0) AS total FROM carrito WHERE usuario_id = ?');
    $stmt->execute([$usuario['id']]);
    return (int) $stmt->fetchColumn();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_valido(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function tarjeta_valida_luhn(string $numero): bool {
    $suma = 0;
    $alterna = false;
    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
        $digito = (int) $numero[$i];
        if ($alterna) {
            $digito *= 2;
            if ($digito > 9) {
                $digito -= 9;
            }
        }
        $suma += $digito;
        $alterna = !$alterna;
    }
    return $suma % 10 === 0;
}

function tarjeta_marca(string $numero): string {
    if (preg_match('/^4/', $numero)) return 'Visa';
    if (preg_match('/^(5[1-5]|2[2-7])/', $numero)) return 'Mastercard';
    if (preg_match('/^3[47]/', $numero)) return 'American Express';
    if (preg_match('/^6(?:011|5)/', $numero)) return 'Discover';
    return 'Tarjeta';
}
