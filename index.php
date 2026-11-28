<?php
require_once __DIR__ . '/includes/helpers.php';
$pageTitle = 'MADE BY ME | Hazlo único, hazlo tuyo';
$heroTransparente = true;
include __DIR__ . '/includes/header.php';
?>

<!-- ===================== HERO ===================== -->
<section class="hero" id="inicio">
  <div class="hero-media" aria-hidden="true"></div>
  <div class="hero-overlay"></div>
  <svg class="wave-decor wave-decor-hero" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>
  <div class="container hero-content">
    <p class="eyebrow eyebrow-light">Hazlo único, hazlo tuyo</p>
    <h1>Diseños personalizados<br>que cuentan tu historia</h1>
    <p class="hero-subtitle">Almohadas, sábanas, cobijas, camisetas, tazas y más, personalizados con serigrafía, bordado y sublimación. Convertimos tus ideas en piezas únicas, hechas con cariño y calidad.</p>
    <div class="hero-buttons">
      <a href="tienda.php" class="btn btn-primary">Ir a la Tienda</a>
      <a href="#proceso" class="btn btn-outline-light">Cómo Funciona</a>
    </div>
  </div>
  <a href="#nosotros" class="scroll-indicator" aria-label="Bajar a la siguiente sección">
    <svg class="icon"><use href="#icon-arrow-down"/></svg>
  </a>
</section>

<!-- ===================== BARRA DE CONFIANZA ===================== -->
<section class="stats-bar">
  <div class="container stats-grid">
    <div class="stat-item">
      <svg class="icon"><use href="#icon-package"/></svg>
      <div>
        <span class="stat-number">100%</span>
        <span class="stat-label">Personalizado</span>
      </div>
    </div>
    <div class="stat-item">
      <svg class="icon"><use href="#icon-needle"/></svg>
      <div>
        <span class="stat-number">Hecho a mano</span>
        <span class="stat-label">Bordado, serigrafía y sublimación</span>
      </div>
    </div>
    <div class="stat-item">
      <svg class="icon"><use href="#icon-truck"/></svg>
      <div>
        <span class="stat-number">Envío Gratis</span>
        <span class="stat-label">En todos los pedidos</span>
      </div>
    </div>
    <div class="stat-item">
      <svg class="icon"><use href="#icon-heart"/></svg>
      <div>
        <span class="stat-number">Hecho con cariño</span>
        <span class="stat-label">Detalle en cada pieza</span>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SOBRE NOSOTROS ===================== -->
<section class="about" id="nosotros">
  <div class="container about-grid">
    <div class="about-text">
      <p class="eyebrow">— Bordado Artesanal</p>
      <h2>Cada puntada,<br>hecha a mano</h2>
      <p class="lead">El bordado le da a cada pieza una textura y calidez únicas. Trabajamos con hilos de alta calidad y técnicas de precisión para lograr acabados finos y duraderos en almohadas, sábanas, cobijas y mucho más.</p>

      <div class="feature-grid">
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-ruler"/></svg></div>
          <h3>Diseño a tu Medida</h3>
          <p>Cada pieza se personaliza según tus ideas, fotos, nombres o frases favoritas.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-needle"/></svg></div>
          <h3>Bordado en Hilo</h3>
          <p>Puntadas precisas y resistentes, ideales para nombres, iniciales y detalles finos.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-fabric"/></svg></div>
          <h3>Materiales Premium</h3>
          <p>Telas seleccionadas cuidadosamente que garantizan suavidad y resistencia.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-truck"/></svg></div>
          <h3>Entrega Puntual</h3>
          <p>Acompañamiento desde el pedido hasta la entrega final de tu producto.</p>
        </div>
      </div>
    </div>

    <div class="about-media">
      <div class="blob-decor blob-decor-lima" aria-hidden="true"></div>
      <div class="about-media-main">
        <img src="img/about-embroidery.jpg" alt="Bordado artesanal en proceso, detalle de hilos y tela" loading="lazy">
      </div>
      <div class="about-media-accent"></div>
      <div class="about-media-small">
        <svg class="icon icon-lg"><use href="#icon-needle"/></svg>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SERIGRAFÍA ===================== -->
<section class="about about-reverse" id="serigrafia">
  <div class="container about-grid">
    <div class="about-media">
      <div class="blob-decor blob-decor-plum2" aria-hidden="true"></div>
      <div class="about-media-main">
        <img src="img/about-serigrafia.jpg" alt="Máquina de serigrafía estampando una camiseta" loading="lazy">
      </div>
      <div class="about-media-accent"></div>
      <div class="about-media-small">
        <svg class="icon icon-lg"><use href="#icon-palette"/></svg>
      </div>
    </div>

    <div class="about-text">
      <p class="eyebrow">— Serigrafía</p>
      <h2>Color y diseño en<br>cada estampado</h2>
      <p class="lead">La serigrafía nos permite imprimir diseños a todo color, logotipos y gráficos grandes con tintas duraderas que resisten el uso diario y el lavado — ideal para piezas con mayor superficie de diseño.</p>

      <div class="feature-grid">
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-palette"/></svg></div>
          <h3>Diseños Full Color</h3>
          <p>Reproducción fiel de logotipos, ilustraciones y diseños con múltiples colores.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-check"/></svg></div>
          <h3>Tinta Duradera</h3>
          <p>Estampados resistentes al lavado y al uso diario, sin desteñir ni agrietarse.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-fabric"/></svg></div>
          <h3>Grandes Superficies</h3>
          <p>Perfecto para diseños amplios en cobijas, sábanas, bolsas y más.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-package"/></svg></div>
          <h3>Producción Ágil</h3>
          <p>Ideal para pedidos en mayor cantidad con tiempos de entrega rápidos.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SUBLIMACIÓN ===================== -->
<section class="about" id="sublimacion">
  <div class="container about-grid">
    <div class="about-text">
      <p class="eyebrow">— Sublimación</p>
      <h2>Tu diseño, en<br>cualquier superficie</h2>
      <p class="lead">La sublimación transfiere tu diseño directo al material con calor y presión, logrando colores vivos y un acabado que no se despega ni se agrieta — perfecta para tazas, platos, pachones y muchos artículos más.</p>

      <div class="feature-grid">
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-star"/></svg></div>
          <h3>Fotos y Diseños HD</h3>
          <p>Reproducción de fotografías, ilustraciones y diseños a todo color con gran detalle.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-check"/></svg></div>
          <h3>Acabado Permanente</h3>
          <p>La tinta se integra al material, sin desvanecerse ni despegarse con el tiempo.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-package"/></svg></div>
          <h3>Tazas, Platos y Más</h3>
          <p>Ideal para cerámica, metal, plástico y textiles sintéticos como pachones.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-gift"/></svg></div>
          <h3>Regalos Únicos</h3>
          <p>Perfecto para detalles personalizados con fotos, frases o diseños propios.</p>
        </div>
      </div>
    </div>

    <div class="about-media">
      <div class="blob-decor blob-decor-lima" aria-hidden="true"></div>
      <div class="about-media-main">
        <img src="img/merch-taza-blanca.jpg" alt="Taza personalizada con sublimación, diseño Made By Me" loading="lazy">
      </div>
      <div class="about-media-accent"></div>
      <div class="about-media-small">
        <svg class="icon icon-lg"><use href="#icon-star"/></svg>
      </div>
    </div>
  </div>
</section>

<!-- ===================== PERSONALIZADOS A TU GUSTO ===================== -->
<section class="about about-reverse" id="personalizados">
  <div class="container about-grid">
    <div class="about-media">
      <div class="blob-decor blob-decor-plum2" aria-hidden="true"></div>
      <div class="about-media-main">
        <img src="img/personalizado-reloj.png" alt="Reloj de pared personalizado Made By Me" loading="lazy">
      </div>
      <div class="about-media-accent"></div>
      <div class="about-media-small">
        <svg class="icon icon-lg"><use href="#icon-gift"/></svg>
      </div>
    </div>

    <div class="about-text">
      <p class="eyebrow">— Personalizados a tu Gusto</p>
      <h2>Manda a hacer<br>lo que imagines</h2>
      <p class="lead">Si lo puedes imaginar, lo podemos hacer realidad: cuadros y relojes personalizados, cajas de recuerdos, placas de bienvenida, marcos para tus mascotas, llaveros y detalles para XV años, cumpleaños, baby shower y cualquier ocasión especial.</p>

      <div class="feature-grid">
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-box"/></svg></div>
          <h3>Cuadros y Placas</h3>
          <p>Relojes, cuadros y placas personalizadas con fotos, frases o el diseño que quieras.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-heart"/></svg></div>
          <h3>Recuerdos Especiales</h3>
          <p>Cajas de recuerdos, marcos para mascotas y detalles con un significado único.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-gift"/></svg></div>
          <h3>Eventos y Celebraciones</h3>
          <p>Llaveros y recuerditos para XV años, baby shower, cumpleaños y bodas.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg class="icon"><use href="#icon-star"/></svg></div>
          <h3>100% a tu Idea</h3>
          <p>Cuéntanos qué tienes en mente y lo diseñamos contigo desde cero.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== MISIÓN, VISIÓN, OBJETIVOS + PROCESO ===================== -->
<section class="essence" id="esencia">
  <svg class="wave-decor wave-decor-essence" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>
  <div class="container">
    <div class="section-heading section-heading-light">
      <p class="eyebrow eyebrow-light">— Nuestra Esencia</p>
      <h2>Misión, visión y el camino<br>hasta tu pedido</h2>
    </div>

    <div class="essence-history">
      <h3 class="essence-history-title">¿Cuál es la historia de esta empresa?</h3>
      <p class="essence-history-text">En pandemia decidí renunciar a un trabajo de 17 años en una empresa internacional, por motivos de querer crecer a nivel profesional, pero con el paso de la pandemia todo se complicó, es por eso que decidí emprender mi propio negocio.</p>
    </div>

    <div class="essence-grid">
      <div class="essence-card">
        <div class="essence-icon"><svg class="icon"><use href="#icon-heart"/></svg></div>
        <h3>Misión</h3>
        <p>Brindar soluciones personalizadas que permitan a cada cliente expresar su identidad de forma auténtica, transformando ideas en productos únicos de alta calidad, con procesos creativos, accesibles y orientados al detalle.</p>
      </div>
      <div class="essence-card">
        <div class="essence-icon"><svg class="icon"><use href="#icon-eye"/></svg></div>
        <h3>Visión</h3>
        <p>Convertirnos en un emprendimiento de moda creativa y personalizada, reconocido por impulsar la autoexpresión y la originalidad, creando piezas que conecten con las personas y marquen tendencia en el mercado.</p>
      </div>
      <div class="essence-card">
        <div class="essence-icon"><svg class="icon"><use href="#icon-target"/></svg></div>
        <h3>Objetivos</h3>
        <p>Ampliar nuestro catálogo, mantener altos estándares de calidad y construir relaciones duraderas con nuestros clientes a través de un servicio cálido y personalizado.</p>
      </div>
    </div>

    <div class="essence-values">
      <h3 class="essence-values-title">Valores</h3>
      <div class="values-list">
        <div class="value-row">
          <div class="value-label"><span class="value-number">1.</span> Honestidad</div>
          <p class="value-desc">Decimos lo que hacemos y hacemos lo que prometemos.</p>
        </div>
        <div class="value-row">
          <div class="value-label"><span class="value-number">2.</span> Compromiso</div>
          <p class="value-desc">No trabajamos por cumplir, creamos hasta que el resultado sea digno de destacar.</p>
        </div>
        <div class="value-row">
          <div class="value-label"><span class="value-number">3.</span> Conexión auténtica</div>
          <p class="value-desc">No atendemos clientes, colaboramos con ideas. Escuchamos, proponemos y creamos juntos.</p>
        </div>
        <div class="value-row">
          <div class="value-label"><span class="value-number">4.</span> Buena calidad</div>
          <p class="value-desc">Cada pieza está diseñada para sobresalir, no para pasar desapercibida.</p>
        </div>
      </div>
    </div>

    <div class="process" id="proceso">
      <div class="process-step">
        <span class="process-number">1</span>
        <h4>Elige tu Producto</h4>
        <p>Explora la tienda y selecciona lo que quieras personalizar.</p>
      </div>
      <div class="process-step">
        <span class="process-number">2</span>
        <h4>Personaliza tu Diseño</h4>
        <p>Cuéntanos tu idea, foto, nombre o frase para darle forma.</p>
      </div>
      <div class="process-step">
        <span class="process-number">3</span>
        <h4>Producción</h4>
        <p>Aplicamos bordado, serigrafía o sublimación con materiales de calidad.</p>
      </div>
      <div class="process-step">
        <span class="process-number">4</span>
        <h4>Entrega</h4>
        <p>Recibe tu pedido listo, revisado y con envío gratis.</p>
      </div>
    </div>

    <div class="essence-cta">
      <a href="tienda.php" class="btn btn-primary">Ir a la Tienda</a>
    </div>
  </div>
</section>

<!-- ===================== CATÁLOGO DESTACADO ===================== -->
<section class="catalog" id="catalogo">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">— Catálogo</p>
      <h2>Algunos de nuestros<br>productos personalizados</h2>
    </div>

    <div class="catalog-grid">
      <article class="catalog-card catalog-card-main">
        <div class="catalog-media"><img src="img/catalog-pillows.jpg" alt="Almohadas personalizadas sobre sofá" loading="lazy"></div>
        <div class="catalog-body">
          <span class="catalog-tag"><svg class="icon icon-sm"><use href="#icon-tag"/></svg> Producto Estrella</span>
          <h3>Almohadas Personalizadas</h3>
          <p>Bordadas o estampadas con nombres, fotos, fechas especiales o el diseño que imagines. Ideales para regalo o para decorar tu hogar.</p>
          <div class="catalog-specs">
            <span><svg class="icon icon-sm"><use href="#icon-fabric"/></svg> Tela suave premium</span>
            <span><svg class="icon icon-sm"><use href="#icon-ruler"/></svg> Varios tamaños</span>
            <span><svg class="icon icon-sm"><use href="#icon-needle"/></svg> Bordado o serigrafía</span>
          </div>
          <a href="tienda.php?categoria=bordado" class="link-arrow">Ver en la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
        </div>
      </article>

      <div class="catalog-side">
        <article class="catalog-card catalog-card-small">
          <div class="catalog-media"><img src="img/catalog-sabanas.jpg" alt="Sábanas dobladas en distintos colores" loading="lazy"></div>
          <div class="catalog-body">
            <h4>Sábanas Bordadas</h4>
            <p>Juegos de sábanas con iniciales o motivos bordados a tu gusto.</p>
            <a href="tienda.php?categoria=bordado" class="link-arrow">Ver en la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
          </div>
        </article>
        <article class="catalog-card catalog-card-small">
          <div class="catalog-media"><img src="img/catalog-cobijas.jpg" alt="Cobija tejida sobre una cama acogedora" loading="lazy"></div>
          <div class="catalog-body">
            <h4>Cobijas y Pachones</h4>
            <p>Cálidos y suaves, personalizados para toda la familia.</p>
            <a href="tienda.php?categoria=bordado" class="link-arrow">Ver en la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
          </div>
        </article>
        <article class="catalog-card catalog-card-small">
          <div class="catalog-media"><img src="img/catalog-bebe.jpg" alt="Cobijas tejidas suaves apiladas para bebé" loading="lazy"></div>
          <div class="catalog-body">
            <h4>Sets para Bebé</h4>
            <p>Mantitas y almohaditas tiernas para recibir a los más pequeños.</p>
            <a href="tienda.php?categoria=bordado" class="link-arrow">Ver en la tienda <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- ===================== GALERÍA INSTAGRAM ===================== -->
<section class="gallery">
  <div class="blob-decor blob-decor-plum" aria-hidden="true"></div>
  <div class="blob-decor blob-decor-lima blob-decor-r" aria-hidden="true"></div>
  <div class="container">
    <div class="section-heading gallery-heading">
      <div>
        <p class="eyebrow">— Inspiración</p>
        <h2>Síguenos en Instagram</h2>
        <p class="lead gallery-lead">Mira nuestros productos personalizados en acción y etiquétanos con tu propia creación.</p>
      </div>
      <a href="#" class="link-arrow">@madebyme <svg class="icon icon-sm"><use href="#icon-arrow-right"/></svg></a>
    </div>

    <div class="hashtag-row">
      <span class="hashtag-pill">#HazloÚnico</span>
      <span class="hashtag-pill">#HazloTuyo</span>
      <span class="hashtag-pill">#MadeByMe</span>
      <span class="hashtag-pill">#PersonalizadoGT</span>
      <span class="hashtag-pill">#HechoAMano</span>
    </div>

    <div class="gallery-grid">
      <a href="https://www.instagram.com/made_by_me_gt?igsh=Y3ZqbWZvdWRxYnll" class="gallery-item gallery-item-large"><img src="img/asd1.jfif" alt="Camisetas personalizadas Made By Me" loading="lazy"><span class="gallery-overlay"><svg class="icon"><use href="#icon-instagram"/></svg></span></a>
      <a href="#" class="gallery-item"><img src="img/merch-bolsa.jpg" alt="Bolsa tote personalizada Made By Me" loading="lazy"><span class="gallery-overlay"><svg class="icon"><use href="#icon-instagram"/></svg></span></a>
      <a href="#" class="gallery-item"><img src="img/merch-termos.jpg" alt="Termos personalizados Made By Me" loading="lazy"><span class="gallery-overlay"><svg class="icon"><use href="#icon-instagram"/></svg></span></a>
      <a href="#" class="gallery-item"><img src="img/merch-tazas.jpg" alt="Tazas de peltre personalizadas Made By Me" loading="lazy"><span class="gallery-overlay"><svg class="icon"><use href="#icon-instagram"/></svg></span></a>
      <a href="#" class="gallery-item"><img src="img/merch-taza-blanca.jpg" alt="Taza blanca personalizada Made By Me" loading="lazy"><span class="gallery-overlay"><svg class="icon"><use href="#icon-instagram"/></svg></span></a>
    </div>
  </div>
</section>

<!-- ===================== UBICACIÓN / CONTACTO ===================== -->
<section class="contact" id="contacto">
  <div class="container contact-grid">
    <div class="contact-info">
      <p class="eyebrow">— Ubicación y Contacto</p>
      <h2>Hablemos de tu<br>próximo pedido</h2>
      <p class="lead">¿Tienes algo muy personalizado en mente que no ves en la tienda? Escríbenos y con gusto te asesoramos.</p>
      <button type="button" class="btn btn-outline-dark" data-open-modal="orderModal">Solicitar Cotización Personalizada</button>

      <ul class="contact-list">
        <li>
          <span class="contact-icon"><svg class="icon"><use href="#icon-pin"/></svg></span>
          <div>
            <strong>Ubicación</strong>
            <p>Ciudad de Guatemala, Guatemala</p>
          </div>
        </li>
        <li>
          <span class="contact-icon"><svg class="icon"><use href="#icon-phone"/></svg></span>
          <div>
            <strong>Teléfono / WhatsApp</strong>
            <p>+502 3035 5112</p>
          </div>
        </li>
        <li>
          <span class="contact-icon"><svg class="icon"><use href="#icon-mail"/></svg></span>
          <div>
            <strong>Correo</strong>
            <p>pedidos@madebyme.com</p>
          </div>
        </li>
        <li>
          <span class="contact-icon"><svg class="icon"><use href="#icon-clock"/></svg></span>
          <div>
            <strong>Horario</strong>
            <p>Lunes a Sábado, 9:00 a.m. – 6:00 p.m.</p>
          </div>
        </li>
      </ul>

      <div class="social-row">
        <a href="https://www.facebook.com/share/1JMjAszbDa/" aria-label="Facebook"><svg class="icon"><use href="#icon-facebook"/></svg></a>
        <a href="https://www.instagram.com/made_by_me_gt?igsh=Y3ZqbWZvdWRxYnll" aria-label="Instagram"><svg class="icon"><use href="#icon-instagram"/></svg></a>
        <a href="https://wa.me/50230355112" aria-label="WhatsApp"><svg class="icon"><use href="#icon-whatsapp"/></svg></a>
      </div>
    </div>

    <div class="contact-map">
      <iframe
        src="https://maps.google.com/maps?q=Zona+1,+Ciudad+de+Guatemala,+Guatemala&z=15&output=embed"
        title="Mapa de ubicación - Zona 1, Ciudad de Guatemala"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen></iframe>
    </div>
  </div>
</section>

<!-- ===================== LLAMADO A LA ACCIÓN ===================== -->
<section class="cta-band">
  <svg class="wave-decor wave-decor-cta" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>
  <svg class="wave-decor wave-decor-cta wave-decor-cta-2" viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="none" stroke-width="60" stroke-linecap="round" d="M-60,260 C60,120 140,420 260,280 C 360,160 420,380 520,260 C 630,130 690,400 800,270 C 900,155 940,330 1060,240"/></svg>
  <div class="container cta-band-inner">
    <div>
      <h2>¿Listo para tu pieza única?</h2>
      <p>Explora la tienda completa y arma tu pedido — envío gratis en todo Guatemala.</p>
    </div>
    <div class="cta-band-buttons">
      <a href="tienda.php" class="btn btn-dark">Ir a la Tienda</a>
      <a href="https://wa.me/50230355112" target="_blank" rel="noopener" class="btn btn-outline-dark">
        <svg class="icon icon-sm"><use href="#icon-whatsapp"/></svg> Escríbenos
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
