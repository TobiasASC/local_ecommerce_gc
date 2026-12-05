@extends('plantilla')
@section('contenido')

<title>Catálogo</title>

<!-- ALERTA DE ERROR -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-lg position-fixed top-0 start-50 translate-middle-x mt-4" 
         role="alert" 
         style="z-index: 9999; width: 90%; max-width: 500px; text-align: center;">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<!-- FIN ALERTA DE ERROR -->

<!-- ENCABEZADO DEL CATÁLOGO -->
<div class="encabezado-catalogo mb-5">
    <div class="container text-center">
        <h1 class="titulo-catalogo fw-bold mb-2">Nuestro Catálogo</h1>
        <p class="subtitulo-catalogo mb-4">Piezas hechas a mano con dedicación, pensadas para regalar o disfrutar cada día</p>
        
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-7">
                <!-- Buscador Principal del Catálogo -->
                <form action="{{ route('catalogo') }}" method="GET" class="buscador-catalogo-form d-flex align-items-center mb-4">
                    <i class="fa-solid fa-magnifying-glass buscador-topbar-icono"></i>
                    <input type="text" name="buscar" class="form-control buscador-topbar-input w-100" 
                           placeholder="Buscar artesanías, bolsos, regalos..." 
                           value="{{ request('buscar') ?? request('query') }}" autocomplete="off">
                    <button class="buscador-topbar-btn" type="submit">
                        <i class="fa-solid fa-magnifying-glass me-1 d-none d-sm-inline"></i> Buscar
                    </button>
                </form>

                <!-- Barra de Categorías (Píldoras) -->
                <div class="categorias-catalogo-scroll d-flex gap-2 justify-content-start justify-content-md-center overflow-auto py-2 px-2">
                    <!-- Botón "Todas" -->
                    <a href="{{ route('catalogo') }}" 
                       class="btn btn-categoria-catalogo rounded-pill px-4 text-nowrap {{ !request()->route('id') ? 'activa' : '' }}">
                        Todas
                    </a>

                    <!-- Botones de Categorías -->
                    @foreach($categorias as $categoria)
                        <a href="{{ route('catalogo.categoria', $categoria->id) }}" 
                           class="btn btn-categoria-catalogo rounded-pill px-4 text-nowrap {{ request()->route('id') == $categoria->id ? 'activa' : '' }}">
                            {{ $categoria->nombre }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRILLA DE PRODUCTOS -->
<div class="container contenedor-reducido mb-5 pb-3">
    @if($productos->isEmpty())
        <div class="tarjeta-vacia-catalogo text-center p-5 mx-auto">
            <div class="icono-categoria-badge mx-auto mb-3">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h3 class="titulo-card-catalogo fw-bold mb-2">No encontramos productos</h3>
            <p class="descripcion-card-catalogo mb-4">Probá buscando con otra palabra o explorá todas nuestras categorías artesanales.</p>
            <a href="{{ route('catalogo') }}" class="btn btn-consultar-catalogo rounded-pill px-4 py-2 text-decoration-none">
                Ver todo el catálogo
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($productos as $producto)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 tarjeta-custom tarjeta-producto-catalogo">
                    
                    <!-- Área de la Imagen -->
                    <div class="card-img-container">
                        <img src="{{ \App\Support\MediaStorage::resolveUrl($producto->imagen_url) }}" class="card-img-top-catalog" alt="{{ $producto->nombre }}">
                    </div>
                    
                    <div class="card-body d-flex flex-column p-3 p-md-4">
                        <!-- Categoría -->
                        <span class="badge categoria-producto mb-2 align-self-start">{{ $producto->categoria->nombre }}</span>

                        <!-- Título -->
                        <h5 class="card-title titulo-card-catalogo fw-bold mb-1">{{ $producto->nombre }}</h5>
                        
                        <!-- Descripción corta -->
                        <p class="card-text descripcion-card-catalogo small mb-3">{{ Str::limit($producto->descripcion, 70) }}</p>
                        
                        <!-- Precio alineado abajo con mt-auto -->
                        <div class="mt-auto mb-3 d-flex align-items-baseline justify-content-between">
                            <h4 class="precio-card-catalogo fw-bold mb-0">${{ number_format($producto->precio_venta, 2) }}</h4>
                            @if($producto->stock_actual <= 0)
                                <span class="badge-sin-stock"><i class="fa-solid fa-circle-xmark me-1"></i>Sin stock</span>
                            @endif
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <!-- Verificamos si hay stock para mostrar los botones de compra -->
                            @if($producto->stock_actual > 0)
                                @auth
                                    <!-- Condicional: Solo el cliente puede interactuar con el carrito -->
                                    @if(Auth::user()->rol && Auth::user()->rol->nombre === 'cliente')
                                        <button type="button" class="btn boton-agregar rounded-pill" id="btn-falso-{{ $producto->id }}" onclick="mostrarCantidad({{ $producto->id }})">
                                            <i class="fa-solid fa-cart-plus me-1"></i> Agregar
                                        </button>
                                        
                                        <!-- Formulario de Cantidades (Oculto por defecto) -->
                                        <form action="{{ route('carrito.agregar') }}" method="POST" id="form-carrito-{{ $producto->id }}" class="d-none w-100">
                                            @csrf 
                                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">

                                            <div class="d-flex align-items-center justify-content-between gap-1 w-100">
                                                <!-- Cancelar -->
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle px-2" onclick="cancelarCantidad({{ $producto->id }})" title="Cancelar">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>

                                                <!-- Menos -->
                                                <button type="button" class="btn btn-sm boton-cantidad rounded-circle px-2" onclick="decrementarCatalogo({{ $producto->id }})">
                                                    <i class="fa-solid fa-minus"></i>
                                                </button>

                                                <!-- Cantidad -->
                                                <input type="text" name="cantidad" id="input-cant-{{ $producto->id }}" value="1" class="form-control form-control-sm text-center border-1" style="width: 45px; border-radius: 10px;" readonly>

                                                <!-- Más -->
                                                <button type="button" class="btn btn-sm boton-cantidad rounded-circle px-2" onclick="incrementarCatalogo({{ $producto->id }}, {{ $producto->stock_actual }})">
                                                    <i class="fa-solid fa-plus"></i>
                                                </button>

                                                <!-- Confirmar -->
                                                <button type="submit" class="btn btn-success btn-sm rounded-circle px-2 m-0" title="Confirmar">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                    <!-- Si es admin, no renderizamos el botón de agregar -->
                                @else
                                    <!-- Si es invitado, lo mandamos al login -->
                                    <a href="{{ route('login') }}" class="btn boton-agregar rounded-pill text-decoration-none">
                                        <i class="fa-solid fa-cart-plus me-1"></i> Agregar
                                    </a>
                                @endauth
                            @endif

                            <!-- El botón de detalles SIEMPRE es visible, haya stock o no -->
                            <a href="{{ route('producto.mostrar', $producto->id) }}" id="btn-vermas-{{ $producto->id }}" class="btn boton-detalle rounded-pill">
                                Ver detalles
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach 
        </div>
    @endif
</div>

<!-- Modal de Éxito -->
<div class="modal fade" id="modalExito" tabindex="-1" aria-labelledby="modalExitoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow text-center p-4" style="background: var(--beige-claro);">
            <div class="modal-body admin-subtitulo">
                <i class="fa-solid fa-circle-check text-success mb-3" style="font-size: 4rem;"></i>
                <h4 class="fw-bold mb-2 titulo" style="color: var(--morado_oscuro);">¡Producto agregado!</h4>
                <p class="descripcion-card-catalogo">El artículo se añadió a tu carrito correctamente.</p>
                <div class="mt-4 d-flex justify-content-center gap-2">
                    <button type="button" class="btn boton-seguir-compra rounded-pill" data-bs-dismiss="modal">Seguir comprando</button>
                    <a href="{{ route('carrito.mostrar') }}" class="btn boton-agregar rounded-pill text-decoration-none">Ir a mi carrito</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts del carrito -->
<script>
    function mostrarCantidad(id) {
        document.getElementById('btn-falso-' + id).classList.add('d-none');
        document.getElementById('btn-vermas-' + id).classList.add('d-none');
        document.getElementById('form-carrito-' + id).classList.remove('d-none');
    }

    function cancelarCantidad(id) {
        document.getElementById('form-carrito-' + id).classList.add('d-none');
        document.getElementById('btn-falso-' + id).classList.remove('d-none');
        document.getElementById('btn-vermas-' + id).classList.remove('d-none');
        document.getElementById('input-cant-' + id).value = 1;
    }

    function incrementarCatalogo(id, maxStock) {
        let input = document.getElementById('input-cant-' + id);
        let val = parseInt(input.value);
        let limite = parseInt(maxStock) || 1;

        if (val < limite) {
            input.value = val + 1;
        } else {
            console.warn("Se alcanzó el límite de stock para este producto");
        }
    }

    function decrementarCatalogo(id) {
        let input = document.getElementById('input-cant-' + id);
        let val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        @if(session('success'))
            var modalExito = new bootstrap.Modal(document.getElementById('modalExito'));
            modalExito.show();
        @endif
    });
</script>

@endsection
