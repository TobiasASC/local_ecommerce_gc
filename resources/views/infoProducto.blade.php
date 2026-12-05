@extends('plantilla')
@section('contenido')
<title>{{ $producto->nombre }}</title>

<div class="container contenedor-reducido py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            
            <!-- Botón Volver al catálogo -->
            <div class="mb-4 text-start">
                <a href="{{ route('catalogo') }}" class="btn boton-volver">
                    <span class="boton-volver-icono"><i class="fa-solid fa-arrow-left"></i></span>
                    <span>Volver al catálogo</span>
                </a>
            </div>

            <!-- Tarjeta Editorial del Producto -->
            <div class="card tarjeta-detalle-producto overflow-hidden">
                <div class="row g-0 align-items-stretch">
                    
                    <!-- Columna Izquierda: Imagen del Producto -->
                    <div class="col-12 col-md-6 detalle-img-wrapper d-flex align-items-center justify-content-center p-4 p-md-5">
                        <img src="{{ \App\Support\MediaStorage::resolveUrl($producto->imagen_url) }}" 
                             class="img-fluid detalle-producto-img" 
                             alt="{{ $producto->nombre }}">
                    </div>

                    <!-- Columna Derecha: Información y Carrito -->
                    <div class="col-12 col-md-6 d-flex flex-column">
                        <div class="card-body p-4 p-md-5 d-flex flex-column h-100 text-start">
                            
                            <!-- Etiquetas superiores -->
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                @if($producto->categoria)
                                    <span class="badge categoria-producto">{{ $producto->categoria->nombre }}</span>
                                @endif
                                @if($producto->stock_actual > 0)
                                    <span class="badge-disponible"><i class="fa-solid fa-sparkles me-1"></i>Hecho a mano · Disponible</span>
                                @else
                                    <span class="badge-sin-stock"><i class="fa-solid fa-circle-xmark me-1"></i>Sin stock</span>
                                @endif
                            </div>

                            <!-- Título -->
                            <h1 class="titulo-detalle-producto fw-bold mb-2">{{ $producto->nombre }}</h1>

                            <!-- Precio -->
                            <div class="precio-detalle-producto fw-bold mb-3">
                                ${{ number_format($producto->precio_venta, 2) }}
                            </div>

                            <hr class="divisor-detalle my-3">
                            
                            <!-- Descripción -->
                            <p class="descripcion-detalle-producto mb-4">
                                {{ $producto->descripcion ?: 'Pieza artesanal elaborada a mano con materiales seleccionados y cuidando cada detalle.' }}
                            </p>

                            <!-- Beneficios informativos -->
                            <div class="detalle-beneficios-box p-3 rounded-4 mb-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>Atención personalizada y entregas coordinadas por WhatsApp</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-regular fa-credit-card"></i>
                                    <span>Aceptamos Mercado Pago, transferencia y efectivo</span>
                                </div>
                            </div>

                            <!-- Botón Agregar al Carrito (Siempre al fondo) -->
                            <div class="mt-auto pt-2">
                                @if($producto->stock_actual > 0)
                                    @auth
                                        <!-- Condicional: Solo el cliente puede interactuar con el carrito -->
                                        @if(Auth::user()->rol && Auth::user()->rol->nombre === 'cliente')
                                            <button type="button" class="btn boton-agregar btn-lg w-100 rounded-pill" id="btn-falso-{{ $producto->id }}" onclick="mostrarCantidad({{ $producto->id }})">
                                                <i class="fa-solid fa-cart-plus me-2"></i> Agregar al carrito
                                            </button>
                                            
                                            <!-- Formulario de Cantidades (Oculto por defecto) -->
                                            <form action="{{ route('carrito.agregar') }}" method="POST" id="form-carrito-{{ $producto->id }}" class="d-none w-100">
                                                @csrf 
                                                <input type="hidden" name="producto_id" value="{{ $producto->id }}">

                                                <div class="d-flex align-items-center justify-content-between gap-2 w-100">
                                                    <!-- Cancelar -->
                                                    <button type="button" class="btn btn-outline-danger rounded-circle px-3 py-2" onclick="cancelarCantidad({{ $producto->id }})" title="Cancelar">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>

                                                    <div class="d-flex align-items-center gap-2">
                                                        <!-- Menos -->
                                                        <button type="button" class="btn boton-cantidad rounded-circle px-3 py-2" onclick="decrementarCatalogo({{ $producto->id }})">
                                                            <i class="fa-solid fa-minus"></i>
                                                        </button>

                                                        <!-- Cantidad -->
                                                        <input type="text" name="cantidad" id="input-cant-{{ $producto->id }}" value="1" class="form-control text-center fw-bold border-1" style="width: 56px; border-radius: 12px;" readonly>

                                                        <!-- Más -->
                                                        <button type="button" class="btn boton-cantidad rounded-circle px-3 py-2" onclick="incrementarCatalogo({{ $producto->id }}, {{ $producto->stock_actual ?? 99 }})">
                                                            <i class="fa-solid fa-plus"></i>
                                                        </button>
                                                    </div>

                                                    <!-- Confirmar -->
                                                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold" title="Confirmar">
                                                        <i class="fa-solid fa-check me-1"></i> Confirmar
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                        <!-- Si es admin, no renderizamos el botón de agregar -->
                                    @else
                                        <!-- Si es invitado, lo mandamos al login -->
                                        <a href="{{ route('login') }}" class="btn boton-agregar btn-lg w-100 rounded-pill text-decoration-none">
                                            <i class="fa-solid fa-cart-plus me-2"></i> Agregar al carrito
                                        </a>
                                    @endauth
                                @else
                                    <span class="badge-sin-stock d-inline-block py-2 px-3"><i class="fa-solid fa-circle-xmark me-1"></i> Actualmente sin stock</span>
                                @endif
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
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
        document.getElementById('form-carrito-' + id).classList.remove('d-none');
    }

    function cancelarCantidad(id) {
        document.getElementById('form-carrito-' + id).classList.add('d-none');
        document.getElementById('btn-falso-' + id).classList.remove('d-none');
        document.getElementById('input-cant-' + id).value = 1;
    }

    function incrementarCatalogo(id, maxStock) {
        let input = document.getElementById('input-cant-' + id);
        let val = parseInt(input.value);
        let limite = parseInt(maxStock) || 99;
        if (val < limite) {
            input.value = val + 1;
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
