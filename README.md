# E-commerce - GC Diseños (Versión Local) 🛍️

Plataforma de e-commerce autogestionable desarrollada en Laravel para **pruebas y ejecución 100% local**. Incluye catálogo de productos, registro e inicio de sesión, carrito de compras, gestión de pedidos y panel completo de administración sin dependencias de servicios externos.

<img width="1905" height="910" alt="image" src="https://github.com/user-attachments/assets/a61d9996-4bba-4877-a3f2-743f6e2610b6" />


## Características principales

*   **Catálogo y Búsqueda:** Visualización de productos por categorías, buscador con sugerencias en tiempo real y vista de detalle de cada artículo.
*   **Autenticación y Roles:** Registro e inicio de sesión con separación de permisos para **Clientes** y **Administradores**.
*   **Carrito y Pedidos:** Carrito de compras completo, control de stock automático, carga de comprobantes de pago e historial de pedidos para el cliente.
*   **Panel de Administración:** Gestión de productos, categorías, usuarios y confirmación de pedidos.
*   **100% Local:** Todas las imágenes de productos y comprobantes se almacenan localmente en `public/` y los datos se gestionan en una base de datos local mediante migraciones y seeders.

## 🛠️ Tecnologías utilizadas

*   **Backend:** PHP, Laravel
*   **Frontend:** Blade, Bootstrap 5, CSS personalizado
*   **Base de Datos:** MariaDB / MySQL (Local)
*   **Almacenamiento de Archivos:** Sistema de archivos local (`public/img/productos` y `public/comprobantes`)

## ⚙️ Guía de Instalación Local

### Paso 1 - Clonar el repositorio
```bash
git clone https://github.com/TobiasASC/local_ecommerce_gc.git
cd local_ecommerce_gc
```

### Paso 2 - Instalar dependencias
```bash
composer install
```

### Paso 3 - Configurar variables de entorno
```bash
cp .env.example .env
```

Generar la clave de la aplicación:
```bash
php artisan key:generate
```

Configurar el archivo `.env` para conectar tu base de datos local:
```env
APP_ENV=local
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=local_ecommerce_gc
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### Paso 4 - Ejecutar migraciones y seeders
```bash
php artisan migrate --seed
```

### Paso 5 - Iniciar el servidor local
```bash
php artisan serve
```

## 👤 Usuarios de prueba (Seeders)

- **Cliente:**
  - Email: `cliente@example.com`
  - Contraseña: `12345678`

- **Administrador:**
  - Email: `admin@example.com`
  - Contraseña: `12345678`

<h4>Desarrollado por Tobias Sanchez Cueba 🚀</h4>
