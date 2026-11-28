document.addEventListener('DOMContentLoaded', function () {
  var header = document.getElementById('siteHeader');
  var navToggle = document.getElementById('navToggle');
  var mainNav = document.getElementById('mainNav');
  var yearEl = document.getElementById('year');

  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  function onScroll() {
    if (window.scrollY > 40) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }
  onScroll();
  window.addEventListener('scroll', onScroll);

  if (navToggle && mainNav) {
    navToggle.addEventListener('click', function () {
      var isOpen = mainNav.classList.toggle('open');
      navToggle.innerHTML = isOpen
        ? '<svg class="icon"><use href="#icon-close"/></svg>'
        : '<svg class="icon"><use href="#icon-menu"/></svg>';
    });

    mainNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mainNav.classList.remove('open');
        navToggle.innerHTML = '<svg class="icon"><use href="#icon-menu"/></svg>';
      });
    });
  }

  var WHATSAPP_NUMBER = '50200000000';

  function openModalById(id) {
    var modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
    mainNav && mainNav.classList.remove('open');
    if (navToggle) navToggle.innerHTML = '<svg class="icon"><use href="#icon-menu"/></svg>';
  }

  function closeModal(modal) {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
  }

  document.querySelectorAll('[data-open-modal]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      var modalId = trigger.getAttribute('data-open-modal');
      openModalById(modalId);
      var product = trigger.getAttribute('data-product');
      if (product && modalId === 'orderModal') {
        var select = document.getElementById('orderProducto');
        if (select) select.value = product;
      }
    });
  });

  document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeModal(overlay);
    });
    overlay.querySelectorAll('[data-close-modal]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        closeModal(overlay);
      });
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay.is-open').forEach(closeModal);
    }
  });

  var orderForm = document.getElementById('orderForm');
  if (orderForm) {
    orderForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var data = new FormData(orderForm);
      var lines = [
        'Hola, quiero agendar un pedido en MADE BY ME:',
        'Producto: ' + data.get('producto'),
        'Cantidad: ' + data.get('cantidad'),
        'Detalles: ' + data.get('detalles'),
        'Nombre: ' + data.get('nombre'),
        'Teléfono: ' + data.get('telefono')
      ];
      if (data.get('correo')) lines.push('Correo: ' + data.get('correo'));
      if (data.get('fecha')) lines.push('Fecha deseada: ' + data.get('fecha'));
      var message = encodeURIComponent(lines.join('\n'));
      window.open('https://wa.me/' + WHATSAPP_NUMBER + '?text=' + message, '_blank', 'noopener');
      var modal = orderForm.closest('.modal-overlay');
      if (modal) closeModal(modal);
      orderForm.reset();
    });
  }

  var paymentOptions = document.getElementById('paymentOptions');
  var cardFields = document.getElementById('cardFields');
  if (paymentOptions && cardFields) {
    var toggleCardFields = function () {
      var seleccionado = paymentOptions.querySelector('input[name="metodo_pago"]:checked');
      cardFields.hidden = !seleccionado || seleccionado.value !== 'tarjeta';
    };
    paymentOptions.querySelectorAll('input[name="metodo_pago"]').forEach(function (input) {
      input.addEventListener('change', toggleCardFields);
    });
    toggleCardFields();
  }

  var tarjetaNumero = document.querySelector('input[name="tarjeta_numero"]');
  if (tarjetaNumero) {
    tarjetaNumero.addEventListener('input', function () {
      var digitos = tarjetaNumero.value.replace(/\D/g, '').slice(0, 19);
      tarjetaNumero.value = digitos.replace(/(.{4})/g, '$1 ').trim();
    });
  }

  var tarjetaVencimiento = document.querySelector('input[name="tarjeta_vencimiento"]');
  if (tarjetaVencimiento) {
    tarjetaVencimiento.addEventListener('input', function () {
      var digitos = tarjetaVencimiento.value.replace(/\D/g, '').slice(0, 4);
      tarjetaVencimiento.value = digitos.length > 2 ? digitos.slice(0, 2) + '/' + digitos.slice(2) : digitos;
    });
  }

  var galleryMainImg = document.getElementById('galleryMainImg');
  var galleryThumbs = document.getElementById('galleryThumbs');
  if (galleryMainImg && galleryThumbs) {
    var thumbButtons = Array.prototype.slice.call(galleryThumbs.querySelectorAll('.gallery-thumb'));
    var activeIndex = 0;

    function showImage(index) {
      activeIndex = (index + thumbButtons.length) % thumbButtons.length;
      var src = thumbButtons[activeIndex].getAttribute('data-src');
      galleryMainImg.setAttribute('src', src);
      thumbButtons.forEach(function (btn, i) {
        btn.classList.toggle('is-active', i === activeIndex);
      });
    }

    thumbButtons.forEach(function (btn, i) {
      btn.addEventListener('click', function () { showImage(i); });
    });

    var prevBtn = document.getElementById('galleryPrev');
    var nextBtn = document.getElementById('galleryNext');
    if (prevBtn) prevBtn.addEventListener('click', function () { showImage(activeIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { showImage(activeIndex + 1); });

    var styleSwatchInputs = document.querySelectorAll('.style-swatch input[name="estilo_imagen"]');
    styleSwatchInputs.forEach(function (input, i) {
      input.addEventListener('change', function () { showImage(i); });
    });
  }

  var revealTargets = document.querySelectorAll(
    '.feature-card, .essence-card, .process-step, .catalog-card, .about-media, .contact-list li, .product-card'
  );
  revealTargets.forEach(function (el) {
    el.classList.add('reveal');
  });

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15 }
  );
  revealTargets.forEach(function (el) {
    observer.observe(el);
  });
});
