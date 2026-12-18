# ERP Perú Cloud

Base inicial de un ERP SaaS modular para pequeñas y medianas empresas peruanas.

## Stack

- Laravel 12
- PHP 8.2+
- SQLite para desarrollo inicial; PostgreSQL recomendado para producción
- Blade/Tailwind preparados para la interfaz

## Núcleo implementado

- Empresas multi-tenant mediante la relación `company_users`.
- Usuarios, roles y permisos por empresa.
- Planes y suscripciones.
- Configuración por empresa.
- Auditoría básica.
- Catálogo de categorías, unidades y productos.
- Almacenes y existencias por producto.
- Movimientos de inventario con saldo posterior.
- Servicio transaccional que impide stock negativo.
- Clientes y ventas.
- Detalle de venta y pagos.
- Caja y movimientos de caja.
- Servicio POS conectado al inventario.
- Proveedores y compras recibidas.
- Actualización automática del costo de productos.
- Cuentas por pagar y pagos parciales.
- Devoluciones de ventas con reposición automática de inventario.
- Reporte de resumen mensual y productos más vendidos.
- Dashboard web inicial disponible en `/dashboard`.
- Inicio de sesión y selección de empresa activa.
- CRUD web de productos con búsqueda y desactivación.
- CRUD web de clientes y proveedores.
- Pantalla inicial de POS para registrar ventas.
- Pantalla inicial de compras para recibir mercadería.
- Navegación condicionada por permisos del rol.
- POS y compras con múltiples líneas de productos.
- Apertura y cierre de caja.
- Reportes filtrables por fecha.
- Multi-sucursal mediante sucursales y almacenes asociados.
- Cola de documentos electrónicos pendiente de proveedor autorizado.
- Flujo de caja con entradas, salidas y saldo neto.
- Proveedor HTTP configurable para documentos electrónicos.
- Comando `electronic-documents:send-pending` para envío controlado.
- Acceso de usuarios asociado a sucursales.
- Conciliación de movimientos bancarios contra caja.
- Seeder con planes Básico, Negocio y Empresa.
- Bandeja CRM de leads recibidos desde una web externa, con búsqueda, filtros y estados de seguimiento.
- API pública limitada para recibir solicitudes comerciales desde el frontend independiente.

## Arranque local

```powershell
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Usuario demo:

- Correo: `admin@erpperu.test`
- Contraseña: `password`

## Verificación

```powershell
php artisan test

# Revisar configuración antes de publicar
php artisan system:check --production
```

Para activar el proveedor electrónico, configura `ELECTRONIC_INVOICING_URL`, `ELECTRONIC_INVOICING_TOKEN` y `ELECTRONIC_INVOICING_PROVIDER` en `.env`, y ejecuta `php artisan electronic-documents:send-pending`.

## Integración con TRAMADO Studio

Configura en la web `NEXT_PUBLIC_ERP_API_URL` y `NEXT_PUBLIC_TRAMADO_COMPANY_SLUG`. En el ERP, agrega el dominio de la web a `CORS_ALLOWED_ORIGINS`. Las solicitudes se registran en `leads` y se gestionan desde `/leads` con el permiso `leads.manage`.
