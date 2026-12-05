@extends('plantilla')
@section('contenido')

<title>Inicio</title>

<div class="banner">
  <div class="blob b1"></div>
  <div class="blob b2"></div>

  <div class="text-side">
    <div class="eyebrow">Hecho a mano</div>
    <h1>Regala algo<br><em>único</em></h1>
    <p class="subtitle">Regalos personalizados y manualidades hechas a mano, pensadas para acompañar cada historia con cariño.</p>
    <div class="cta-row">
      <a href="/catalogo" class="cta">
        Ver catálogo
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
      </a>
    </div>
  </div>

  <div class="gallery" aria-label="Collage de creaciones artesanales GC Diseños">
    <div class="collage-halo"></div>
    <div class="pic p1" title="Creación artesanal GC Diseños"></div>
    <div class="pic p2" title="Creación artesanal GC Diseños"></div>
    <div class="pic p3" title="Creación artesanal GC Diseños"></div>
    <div class="pic p4" title="Creación artesanal GC Diseños"></div>
    <div class="pic p5" title="Creación artesanal GC Diseños"></div>
    <div class="pic p6" title="Corona artesanal navideña GC Diseños"></div>
  </div>
</div>

<!-- CARRUSEL / CINTA INFORMATIVA DEBAJO DEL BANNER -->
<div class="cinta-beneficios" aria-label="Información de pagos y entregas">
  <div class="cinta-beneficios-mask">
    <div class="cinta-beneficios-track">
      <!-- Grupo 1 -->
      <div class="cinta-beneficios-grupo">
        <span class="cinta-item">
          PAGOS CON MERCADO PAGO <i class="fa-regular fa-credit-card"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          ENTREGAS COORDINADAS POR WHATSAPP <i class="fa-brands fa-whatsapp"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-badge">
          HECHO A MANO<br>CON AMOR
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          PAGOS EN EFECTIVO Y TRANSFERENCIA <i class="fa-solid fa-money-bill-wave"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          PAGOS CON MERCADO PAGO <i class="fa-regular fa-credit-card"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          ENTREGAS COORDINADAS POR WHATSAPP <i class="fa-brands fa-whatsapp"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          PAGOS EN EFECTIVO Y TRANSFERENCIA <i class="fa-solid fa-money-bill-wave"></i>
        </span>
        <span class="cinta-dot">·</span>
      </div>

      <!-- Grupo 2 (Duplicado exacto para efecto infinito continuo) -->
      <div class="cinta-beneficios-grupo" aria-hidden="true">
        <span class="cinta-item">
          PAGOS CON MERCADO PAGO <i class="fa-regular fa-credit-card"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          ENTREGAS COORDINADAS POR WHATSAPP <i class="fa-brands fa-whatsapp"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-badge">
          HECHO A MANO<br>CON AMOR
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          PAGOS EN EFECTIVO Y TRANSFERENCIA <i class="fa-solid fa-money-bill-wave"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          PAGOS CON MERCADO PAGO <i class="fa-regular fa-credit-card"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          ENTREGAS COORDINADAS POR WHATSAPP <i class="fa-brands fa-whatsapp"></i>
        </span>
        <span class="cinta-dot">·</span>
        <span class="cinta-item">
          PAGOS EN EFECTIVO Y TRANSFERENCIA <i class="fa-solid fa-money-bill-wave"></i>
        </span>
        <span class="cinta-dot">·</span>
      </div>
    </div>
  </div>
</div>



<section class="seccion-categoria py-5" id="categorias">
    <div class="container contenedor-reducido">
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="titulo-inicio fw-bold">Categorías</h1>
            <p class="subtitulo-seccion fs-5">Regala lo que más gusta</p>
        </div>
        
        <div class="row justify-content-center text-center g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card p-4 tarjeta-custom tarjeta-categoria h-100">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icono-categoria-badge mb-3">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <h2 class="fw-bold fs-3 mb-2">Bolsos</h2>
                        <p class="fs-6 mb-0">Diseños exclusivos y funcionales, pensados para acompañarte en tu día a día con comodidad y un estilo único.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card p-4 tarjeta-custom tarjeta-categoria h-100">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icono-categoria-badge mb-3">
                            <i class="fa-regular fa-face-kiss-wink-heart"></i>
                        </div>
                        <h2 class="fw-bold fs-3 mb-2">Decoraciones</h2>
                        <p class="fs-6 mb-0">Detalles únicos y llenos de calidez para darle vida a cada rincón y convertir cualquier espacio en un verdadero hogar.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card p-4 tarjeta-custom tarjeta-categoria h-100">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icono-categoria-badge mb-3">
                            <i class="fa-solid fa-key"></i>
                        </div>
                        <h2 class="fw-bold fs-3 mb-2">Llaveros</h2>
                        <p class="fs-6 mb-0">Un pequeño gran detalle para regalar o regalarte. Llevá siempre con vos un accesorio original, artesanal y con mucho estilo.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="seccion-destacados py-5" id="destacados">
    <div class="container contenedor-reducido">
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="titulo-inicio fw-bold">Productos destacados</h1>
            <p class="subtitulo-seccion fs-5">Piezas hechas a mano con dedicación en cada detalle</p>
        </div>
        
        <!-- Contenedor principal que oculta lo que se sale de la pantalla -->
        <div class="marquee-container" data-aos="fade-up" data-aos-delay="100">
            <!-- La pista que se mueve -->
            <div class="marquee-track">
                

                <!-- Tarjeta 1 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/atrapa-sueños-vive.jpeg" alt="Producto de Graciela Cueba" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Atrapasueños Vive</h2>
                        <p class="subtitulo-producto-destacado fs-6">Detalles encapsulados para llevar un pedacito de arte a todos lados.</p>
                    </div>
                </div>

                <!-- Tarjeta 2 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/bolsa-arpillera-cuadrados.jpeg" alt="Producto de Graciela Cueba" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Bolsa Arpillera</h2>
                        <p class="subtitulo-producto-destacado fs-6">Calidez y estilo rústico para llevar.</p>
                    </div>
                </div>

                <!-- Tarjeta 3 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/bolso-lienzo-tela.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Bolsa de tela</h2>
                        <p class="subtitulo-producto-destacado fs-6">Práctica, cómoda y con un diseño que destaca del resto.</p>
                    </div>
                </div>
                
                <!-- Tarjeta 4 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/bolsa-baño.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Bolsa para Baño</h2>
                        <p class="subtitulo-producto-destacado fs-6">Un toque especial para organizar tus espacios con estilo.</p>
                    </div>
                </div>

                <!-- ================= GRUPO 2 (Duplicado exacto para el efecto infinito) ================= -->
                <!-- Tarjeta 1 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/1785696115_casa-decorativa.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Casa decorativa</h2>
                        <p class="subtitulo-producto-destacado fs-6">Diseño único y artesanal, ideal para acompañar tus tardes.</p>
                    </div>
                </div>

                <!-- Tarjeta 2 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/atrapa-sueños-vive.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Atrapasueños Vive</h2>
                        <p class="subtitulo-producto-destacado fs-6">Detalles encapsulados para llevar un pedacito de arte a todos lados.</p>
                    </div>
                </div>

                <!-- Tarjeta 3 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/bolsa-arpillera-cuadrados.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Bolsa Arpillera</h2>
                        <p class="subtitulo-producto-destacado fs-6">Calidez y estilo rústico para llevar.</p>
                    </div>
                </div>

                <!-- Tarjeta 4 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/bolso-lienzo-tela.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Bolsa de tela</h2>
                        <p class="subtitulo-producto-destacado fs-6">Práctica, cómoda y con un diseño que destaca del resto.</p>
                    </div>
                </div>
                
                <!-- Tarjeta 5 -->
                <div class="card p-3 tarjeta-custom tarjeta-slider">
                    <div class="card-body">
                        <img src="img/destacados/bolsa-baño.jpeg" alt="Producto de GC" class="img-destacada-ajustada mb-3">
                        <h2 class="titulo-producto-destacado fw-bold fs-4">Bolsa para Baño</h2>
                        <p class="subtitulo-producto-destacado fs-6">Un toque especial para organizar tus espacios con estilo.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- SECCIÓN DE CONTACTO DINÁMICA -->
<section class="seccion-contacto py-5" id="contacto">
    <div class="container contenedor-reducido">
        <div class="text-center mb-5" data-aos="fade-down">
            <h1 class="titulo-inicio fw-bold">Contacto</h1>
            <p class="subtitulo-seccion fs-5">Estamos aquí para ayudarte a crear el regalo perfecto.</p>
        </div>
        
        <div class="row justify-content-center text-center g-4">
            
            <!-- WhatsApp -->
            <div class="col-12 col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card h-100 p-4 tarjeta-contacto border-0 rounded-4">
                    <div class="icono-flotante mx-auto mb-3">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <h4 class="titulo-contacto-card fw-bold">WhatsApp</h4>
                    <p class="subtitulo-contacto-card mb-4">Consultas y pedidos personalizados</p>
                    <a href="#" class="btn btn-contacto-marca rounded-pill mt-auto fw-bold">Enviar mensaje</a>
                </div>
            </div>

            <!-- Facebook -->
            <div class="col-12 col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="card h-100 p-4 tarjeta-contacto border-0 rounded-4">
                    <div class="icono-flotante mx-auto mb-3">
                        <i class="fa-brands fa-square-facebook"></i>
                    </div>
                    <h4 class="titulo-contacto-card fw-bold">Facebook</h4>
                    <p class="subtitulo-contacto-card mb-4">Novedades y trabajos realizados</p>
                    <a href="#" class="btn btn-contacto-marca rounded-pill mt-auto fw-bold">Seguir página</a>
                </div>
            </div>

            <!-- Instagram -->
            <div class="col-12 col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="card h-100 p-4 tarjeta-contacto border-0 rounded-4">
                    <div class="icono-flotante mx-auto mb-3">
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                    <h4 class="titulo-contacto-card fw-bold">Instagram</h4>
                    <p class="subtitulo-contacto-card mb-4">@gcdiseños</p>
                    <a href="#" class="btn btn-contacto-marca rounded-pill mt-auto fw-bold">Seguir página</a>
                </div>
            </div>

        </div>
    </div>
</section>


@endsection