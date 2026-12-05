<div class="footer-wrapper py-5">
    <div class="container contenedor-reducido">
        <div class="row g-4 align-items-start justify-content-between">
            <!-- Columna 1: Marca e identidad -->
            <div class="col-12 col-md-4 text-center text-md-start">
                <a href="{{ route('inicio') }}" class="d-inline-flex align-items-center text-decoration-none gap-3 mb-3">
                    <img src="/img/logo.PNG" class="logo-footer" alt="Logo GC Diseños">
                    <div class="text-start">
                        <span class="footer-marca-nombre d-block">
                            <span class="marca-gc">GC</span><span class="marca-disenos">Diseños</span>
                        </span>
                        <span class="footer-marca-lema">Arte &amp; Manualidades</span>
                    </div>
                </a>
                <p class="footer-descripcion mb-0">
                    Regalos personalizados y creaciones artesanales hechas a mano, pensadas para acompañar cada momento especial con calidez y dedicación.
                </p>
            </div>

            <!-- Columna 2: Navegación -->
            <div class="col-6 col-md-3 text-center text-md-start">
                <h5 class="footer-titulo">Navegación</h5>
                <ul class="list-unstyled footer-lista mb-0">
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('catalogo') }}">Catálogo</a></li>
                    <li><a href="{{ route('inicio') }}#categorias">Categorías</a></li>
                    <li><a href="{{ route('inicio') }}#destacados">Destacados</a></li>
                    <li><a href="{{ route('inicio') }}#contacto">Contacto</a></li>
                </ul>
            </div>

            <!-- Columna 3: Contacto y Redes -->
            <div class="col-6 col-md-4 text-center text-md-start">
                <h5 class="footer-titulo">Contacto</h5>
                <ul class="list-unstyled footer-contacto-lista mb-0">
                    <li>
                        <a href="#" class="footer-contacto-link">
                            <span class="footer-icono-badge"><i class="fa-brands fa-whatsapp"></i></span>
                            <span>Consultas por WhatsApp</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-contacto-link">
                            <span class="footer-icono-badge"><i class="fa-brands fa-instagram"></i></span>
                            <span>@gcdiseños</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-contacto-link">
                            <span class="footer-icono-badge"><i class="fa-brands fa-square-facebook"></i></span>
                            <span>GC Diseños</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom mt-4 pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-center">
            <p class="mb-0">© 2026 <strong>GC Diseños</strong>. Todos los derechos reservados.</p>
            <span class="footer-sello">Hecho a mano con amor ✦</span>
        </div>
    </div>
</div>
