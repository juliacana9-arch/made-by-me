<!-- ===================== FOOTER ===================== -->
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a href="<?= $home ?: '#inicio' ?>" class="logo footer-logo"><img class="logo-mark" src="<?= $rutaBase ?>img/logo.png" alt="MADE BY ME"><span class="logo-name">MADE BY ME</span></a>
      <p><em>Hazlo único, hazlo tuyo.</em> Productos personalizados hechos con serigrafía, bordado y sublimación, con cariño y atención al detalle.</p>
      <div class="social-row">
        <a href="https://www.facebook.com/share/1JMjAszbDa/" aria-label="Facebook"><svg class="icon"><use href="#icon-facebook"/></svg></a>
        <a href="https://www.instagram.com/made_by_me_gt?igsh=Y3ZqbWZvdWRxYnll" aria-label="Instagram"><svg class="icon"><use href="#icon-instagram"/></svg></a>
        <a href="https://wa.me/50230355112" aria-label="WhatsApp"><svg class="icon"><use href="#icon-whatsapp"/></svg></a>
      </div>
    </div>
    <div class="footer-col">
      <h5>Enlaces</h5>
      <a href="<?= $home ?: '#inicio' ?>">Inicio</a>
      <a href="<?= $rutaBase ?>tienda.php">Tienda</a>
      <a href="<?= $home ?>#nosotros">Bordado</a>
      <a href="<?= $home ?>#serigrafia">Serigrafía</a>
      <a href="<?= $home ?>#sublimacion">Sublimación</a>
      <a href="<?= $home ?>#personalizados">Personalizados</a>
    </div>
    <div class="footer-col">
      <h5>Contacto</h5>
      <a href="<?= $home ?>#contacto">Ciudad de Guatemala, Guatemala</a>
      <a href="<?= $home ?>#contacto">+502 3035 5112</a>
      <a href="<?= $home ?>#contacto">pedidos@madebyme.com</a>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <p>&copy; <span id="year"></span> MADE BY ME. Todos los derechos reservados Julia Caná.</p>
    </div>
  </div>
</footer>

<a href="https://wa.me/50230355112" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Escríbenos por WhatsApp">
  <svg class="icon"><use href="#icon-whatsapp"/></svg>
</a>

<!-- ===================== MODAL: AGENDAR PEDIDO (cotización rápida) ===================== -->
<div class="modal-overlay" id="orderModal" aria-hidden="true">
  <div class="modal modal-wide" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
    <button type="button" class="modal-close" data-close-modal aria-label="Cerrar">
      <svg class="icon"><use href="#icon-close"/></svg>
    </button>

    <form class="modal-form" id="orderForm">
      <h3 id="orderModalTitle">Solicita una cotización</h3>
      <p class="modal-subtitle">¿No encuentras justo lo que buscas? Cuéntanos tu idea y te contactamos por WhatsApp.</p>

      <div class="form-row">
        <label class="form-group">
          <span>Producto</span>
          <select name="producto" id="orderProducto" required>
            <option value="">Selecciona un producto</option>
            <option>Almohadas Personalizadas</option>
            <option>Sábanas Bordadas</option>
            <option>Cobijas y Pachones</option>
            <option>Sets para Bebé</option>
            <option>Camisetas Personalizadas</option>
            <option>Tazas / Sublimación</option>
            <option>Otro</option>
          </select>
        </label>
        <label class="form-group">
          <span>Cantidad</span>
          <input type="number" name="cantidad" min="1" value="1" required>
        </label>
      </div>

      <label class="form-group">
        <span>Detalles de personalización</span>
        <textarea name="detalles" rows="3" placeholder="Nombres, colores, frases, referencias..." required></textarea>
      </label>

      <div class="form-row">
        <label class="form-group">
          <span>Nombre completo</span>
          <input type="text" name="nombre" required placeholder="Tu nombre" value="<?= $usuarioSesion ? e($usuarioSesion['nombre']) : '' ?>">
        </label>
        <label class="form-group">
          <span>Teléfono</span>
          <input type="tel" name="telefono" required placeholder="+502 3035 5112" value="<?= $usuarioSesion ? e($usuarioSesion['telefono'] ?? '') : '' ?>">
        </label>
      </div>

      <button type="submit" class="btn btn-primary form-submit">
        <svg class="icon icon-sm"><use href="#icon-send"/></svg>
        Enviar por WhatsApp
      </button>
      <p class="form-note">Al enviar, se abrirá WhatsApp con el resumen de tu solicitud lista para confirmarla con nosotros.</p>
    </form>
  </div>
</div>

<script src="<?= $rutaBase ?>js/main.js?v=<?= filemtime(__DIR__ . '/../js/main.js') ?>"></script>
</body>
</html>
