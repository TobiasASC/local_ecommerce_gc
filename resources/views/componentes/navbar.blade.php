<!-- barra de navegacion para las vistas -->
<nav class="navbar navbar-expand-lg diseño-navbar">
    <div class="container">
        <button class="navbar-toggler mx-auto my-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars me-2"></i><span>Menú</span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
            <div class="navbar-nav navbar-links-wrapper align-items-center gap-2 gap-lg-5 py-2 py-lg-0">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" aria-current="page" href="/">INICIO</a>
                <a class="nav-link {{ request()->is('catalogo') || request()->is('categorias/*') || request()->is('producto/*') ? 'active' : '' }}" href="/catalogo">CATÁLOGO</a>
                <a class="nav-link" href="{{ route('inicio') }}#destacados">DESTACADOS</a>
                <a class="nav-link" href="{{ route('inicio') }}#contacto">CONTACTO</a>
            </div>
        </div>
    </div>
</nav>
