<div class="container-fluid diseño-topbar py-2">
    <div class="row align-items-center g-2">
        
        <!-- Izquierda: Logo + Nombre del emprendimiento -->
        <div class="col-8 col-md-4 col-lg-4 col-xl-3 d-flex align-items-center">
            <a href="{{ route('inicio') }}" class="marca-topbar d-inline-flex align-items-center text-decoration-none gap-2">
                <div class="logo-wrapper flex-shrink-0">
                    <img src="/img/logo.PNG" class="logo" alt="Logo GC Diseños">
                </div>
                <div class="marca-texto d-flex flex-column justify-content-center">
                    <span class="marca-nombre">
                        <span class="marca-gc">GC</span><span class="marca-disenos">Diseños</span><span class="marca-destello" aria-hidden="true">✦</span>
                    </span>
                    <span class="marca-lema">Arte &amp; Manualidades</span>
                </div>
            </a>
        </div>

        <!-- Centro: Buscador -->
        <div class="col-12 col-md-5 col-lg-6 col-xl-6 order-3 order-md-2 mt-2 mt-md-0 d-none d-md-flex justify-content-center" id="wrapper-buscador">
            <div id="contenedor-buscador" class="position-relative w-100" style="max-width: 520px;">
                <form action="{{ url('/productos/buscar') }}" method="GET" class="buscador-topbar-form w-100 d-flex align-items-center position-relative">
                    <i class="fa-solid fa-magnifying-glass buscador-topbar-icono"></i>
                    <input type="text" id="buscador-topbar" name="query" class="form-control buscador-topbar-input w-100" placeholder="Buscar artesanías, bolsos, regalos..." aria-label="Buscar" autocomplete="off" value="{{ request('query') ?? request('buscar') }}">
                    <button type="submit" class="buscador-topbar-btn" aria-label="Buscar">
                        Buscar
                    </button>
                </form>
                
                <!-- Contenedor de Sugerencias (Absoluto y forzado hacia abajo) -->
                <div id="sugerencias-container-topbar" class="sugerencias-dropdown position-absolute w-100 mt-2" style="z-index: 1050; display: none; top: 100%; left: 0; max-height: 300px; overflow-y: auto;"></div>
            </div>
        </div>

        <!-- Derecha: Iconos -->
        <div class="col-4 col-md-3 col-lg-2 col-xl-3 order-2 order-md-3 d-flex justify-content-end align-items-center gap-3 fs-3">
            
            <!-- Botón Lupa exclusivo para móvil (alineado a la derecha con los iconos) -->
            <button class="btn d-md-none fs-4 text-light p-0" id="btn-lupa-movil" type="button">
                <i class="fa-solid fa-magnifying-glass color-iconos-topbar"></i>
            </button>

            @auth
                @if(Auth::user()->rol && Auth::user()->rol->nombre === 'admin')
                    <!-- Dropdown Admin -->
                    <div class="dropdown">
                        <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" class="text-decoration-none">
                            <i class="fa-solid fa-circle-user color-iconos-topbar"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end fs-6 shadow">
                            <li><a class="dropdown-item" href="{{ route('admin.clientes') }}">Gestionar</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="/logout" method="POST" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <!-- Ícono carrito (solo cliente) -->
                    <a href="{{ route('carrito.mostrar') }}">
                        <i class="fa-solid fa-cart-shopping color-iconos-topbar"></i>
                    </a>

                    <!-- Dropdown Cliente -->
                    <div class="dropdown">
                        <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" class="text-decoration-none">
                            <i class="fa-solid fa-circle-user color-iconos-topbar"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end fs-6 shadow">
                            <li><a class="dropdown-item" href="{{ route('cliente.cuenta') }}">Mi perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="/logout" method="POST" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif
            @else
                <!-- Invitado -->
                <a href="/login">
                    <i class="fa-solid fa-circle-user color-iconos-topbar"></i>
                </a>
            @endauth
        </div>
        
    </div>
</div>

<script>
    // Toggle buscador en móvil
    document.getElementById('btn-lupa-movil').addEventListener('click', function() {
        const wrapper = document.getElementById('wrapper-buscador');
        wrapper.classList.toggle('d-none');
        wrapper.classList.toggle('d-flex');
    });

    // Petición AJAX para sugerencias
    document.getElementById('buscador-topbar').addEventListener('input', function() {
        let query = this.value;
        let container = document.getElementById('sugerencias-container-topbar');

        if (query.length < 2) {
            container.style.display = 'none';
            return;
        }

        fetch(`{{ route('productos.sugerencias') }}?query=${query}`)
            .then(response => response.json())
            .then(data => {
                container.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(producto => {
                        let item = document.createElement('a');
                        item.href = `/producto/${producto.id}`;
                        item.className = 'dropdown-item p-3 text-dark border-bottom d-block sugerencia-item';
                        item.style.cursor = 'pointer';
                        item.style.textDecoration = 'none';
                        item.textContent = producto.nombre;

                        container.appendChild(item);
                    });
                    container.style.display = 'block';
                } else {
                    container.style.display = 'none';
                }
            })
            .catch(error => {
                console.error("Error al buscar productos:", error);
                container.style.display = 'none';
            });
    });

    // Ocultar al hacer clic fuera del buscador
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('wrapper-buscador');
        const buscador = document.getElementById('buscador-topbar');
        const btnLupa = document.getElementById('btn-lupa-movil');
        const container = document.getElementById('sugerencias-container-topbar');

        if (buscador && btnLupa && container) {
            if (!buscador.contains(e.target) && !btnLupa.contains(e.target) && !container.contains(e.target)) {
                container.style.display = 'none';
                if (window.innerWidth < 768 && wrapper && !wrapper.contains(e.target)) {
                    wrapper.classList.add('d-none');
                    wrapper.classList.remove('d-flex');
                }
            }
        }
    });
</script>
