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
$correoEnviado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correoEnviado = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($correoEnviado === '' || $password === '') {
        $error = 'Completa tu correo y contraseña.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nombre, password_hash FROM usuarios WHERE correo = ?');
        $stmt->execute([$correoEnviado]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $usuario['id'];
            header('Location: ' . $next);
            exit;
        }
        $error = 'Correo o contraseña incorrectos.';
    }
}

$pageTitle = 'Iniciar Sesión | MADE BY ME';
include __DIR__ . '/includes/header.php';
?>

<section class="auth-page">
  <div class="container auth-wrap">
    <div class="modal modal-static">
      <h3>Bienvenida de vuelta</h3>
      <p class="modal-subtitle">Ingresa a tu cuenta para comprar, guardar favoritos y ver tus pedidos.</p>

      <?php if ($error): ?>
        <p class="form-error"><?= e($error) ?></p>
      <?php endif; ?>

      <form class="modal-form" method="post" action="login.php">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <label class="form-group">
          <span>Correo electrónico</span>
          <input type="email" name="correo" required placeholder="tucorreo@ejemplo.com" value="<?= e($correoEnviado) ?>">
        </label>
        <label class="form-group">
          <span>Contraseña</span>
          <input type="password" name="password" required placeholder="••••••••">
        </label>
        <button type="submit" class="btn btn-primary form-submit">Iniciar Sesión</button>
        <p class="form-note">¿No tienes cuenta? <a href="registro.php?next=<?= urlencode($next) ?>">Crea una aquí</a>.</p>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
