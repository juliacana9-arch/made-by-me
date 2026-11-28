<?php
require_once __DIR__ . '/includes/helpers.php';

if (usuario_actual()) {
    header('Location: mi-cuenta.php');
    exit;
}

$next = $_GET['next'] ?? $_POST['next'] ?? 'tienda.php';
if (!preg_match('#^(admin/)?[a-zA-Z0-9_\-]+\.php(\?.*)?$#', $next)) {
    $next = 'tienda.php';
}

$error = '';
$valores = ['nombre' => '', 'correo' => '', 'telefono' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['nombre'] = trim($_POST['nombre'] ?? '');
    $valores['correo'] = trim($_POST['correo'] ?? '');
    $valores['telefono'] = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($valores['nombre'] === '' || $valores['correo'] === '' || $password === '') {
        $error = 'Completa nombre, correo y contraseña.';
    } elseif (!filter_var($valores['correo'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Ingresa un correo electrónico válido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE correo = ?');
        $stmt->execute([$valores['correo']]);
        if ($stmt->fetch()) {
            $error = 'Ya existe una cuenta con ese correo. Intenta iniciar sesión.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, correo, password_hash, telefono) VALUES (?, ?, ?, ?)');
            $stmt->execute([$valores['nombre'], $valores['correo'], $hash, $valores['telefono'] ?: null]);
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $pdo->lastInsertId();
            header('Location: ' . $next);
            exit;
        }
    }
}

$pageTitle = 'Crear Cuenta | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="auth-page">
  <div class="container auth-wrap">
    <div class="modal modal-static">
      <h3>Crea tu cuenta</h3>
      <p class="modal-subtitle">Regístrate para comprar, guardar favoritos y dar seguimiento a tus pedidos.</p>

      <?php if ($error): ?>
        <p class="form-error"><?= e($error) ?></p>
      <?php endif; ?>

      <form class="modal-form" method="post" action="registro.php">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <label class="form-group">
          <span>Nombre completo</span>
          <input type="text" name="nombre" required placeholder="Tu nombre" value="<?= e($valores['nombre']) ?>">
        </label>
        <label class="form-group">
          <span>Correo electrónico</span>
          <input type="email" name="correo" required placeholder="tucorreo@ejemplo.com" value="<?= e($valores['correo']) ?>">
        </label>
        <label class="form-group">
          <span>Teléfono</span>
          <input type="tel" name="telefono" placeholder="+502 0000 0000" value="<?= e($valores['telefono']) ?>">
        </label>
        <div class="form-row">
          <label class="form-group">
            <span>Contraseña</span>
            <input type="password" name="password" required placeholder="Mínimo 6 caracteres">
          </label>
          <label class="form-group">
            <span>Confirmar contraseña</span>
            <input type="password" name="password2" required placeholder="Repite tu contraseña">
          </label>
        </div>
        <button type="submit" class="btn btn-primary form-submit">Crear Cuenta</button>
        <p class="form-note">¿Ya tienes cuenta? <a href="login.php?next=<?= urlencode($next) ?>">Inicia sesión aquí</a>.</p>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
