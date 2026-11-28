CÓMO ACTIVAR EL ENVÍO REAL DE FACTURAS POR CORREO
====================================================================

El sitio ya tiene instalado PHPMailer (en includes/PHPMailer/) y todo el
código listo. Solo falta que actives tu propia cuenta de Gmail como
remitente. Son 3 pasos:

1. Activa la verificación en 2 pasos en tu cuenta de Gmail (si no la
   tienes activada, Google no te dejará crear una contraseña de app):
   https://myaccount.google.com/security

2. Crea una "Contraseña de aplicación":
   https://myaccount.google.com/apppasswords
   Elige cualquier nombre (ej. "MadeByMe") y Google te dará un código
   de 16 letras.

3. Abre el archivo: config\mail_config.php (en la carpeta del proyecto)
   y rellena:
     - 'habilitado' => true,
     - 'usuario'    => 'tucorreo@gmail.com',
     - 'password'   => 'la contraseña de 16 letras que te dio Google',
   Guarda el archivo. No necesitas reiniciar Apache ni tocar nada más.

Después de esto, cada pedido enviará automáticamente la factura al
correo con el que el cliente se registró.

Nunca compartas esa contraseña de aplicación por chat, correo o subas
el archivo mail_config.php a un repositorio público — vive solo en tu
computadora. Si algún día se filtra, puedes revocarla y crear otra
desde la misma página de Google sin afectar tu contraseña principal.
