<?php
// ====================================================================
// MODELO de la configuración de correo (para enviar la factura por Gmail).
// Copia este archivo como "mail_config.php" en esta misma carpeta y
// rellena tu correo y tu contraseña de aplicación de Google.
//
// 1. Ve a https://myaccount.google.com/apppasswords (necesitas tener
//    activada la verificación en 2 pasos en tu cuenta de Gmail).
// 2. Genera una "Contraseña de aplicación" (16 letras, sin espacios).
// 3. Pon tu correo y esa contraseña abajo y cambia 'habilitado' a true.
//
// mail_config.php NO se sube a GitHub (está en .gitignore).
// ====================================================================

return [
    'habilitado' => false,
    'host' => 'smtp.gmail.com',
    'puerto' => 587,
    'usuario' => 'tu-correo@gmail.com',
    'password' => 'contraseña-de-16-letras',
    'nombre_remitente' => 'MADE BY ME',
];
