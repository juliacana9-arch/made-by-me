# MADE BY ME

Tienda en línea de productos personalizados (bordados, pines, gorras, flores y más), hecha con PHP y MySQL.

## Qué tiene

- Catálogo con categorías, fotos y colores por producto
- Carrito, favoritos y pedidos
- Registro e inicio de sesión de clientes
- Factura del pedido (se puede enviar por correo con Gmail)
- Panel de administrador para productos y pedidos

## Cómo correrlo en tu PC (XAMPP)

1. Copia esta carpeta dentro de `C:\xampp\htdocs\` con el nombre `MADE BY ME`.
2. En el panel de XAMPP enciende **Apache** y **MySQL**.
3. En phpMyAdmin (http://localhost/phpmyadmin/) crea la base `made_by_me_db` e importa `database/schema.sql` y luego `database/migracion_personalizacion.sql`.
4. Revisa los datos de conexión en `config/db.php` (en XAMPP: usuario `root`, sin contraseña).
5. Abre http://localhost/MADE%20BY%20ME/

## Correo (opcional)

Para que la factura se envíe por correo, copia `config/mail_config.example.php` como `config/mail_config.php` y pon tu correo y tu contraseña de aplicación de Google. Ese archivo no se sube a GitHub.

## Cuentas

- Las cuentas nuevas (desde **Registrarse**) son de cliente y ven el catálogo.
- Las cuentas de administrador (`es_admin = 1` en la tabla `usuarios`) entran al panel de productos.
