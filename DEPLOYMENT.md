# Despliegue de ERP Perú Cloud

## Estado

La aplicación está lista para una demo y pruebas internas. Antes de producción hay que completar las credenciales de correo, pasarela de pagos y proveedor de facturación electrónica.

## Preparación del servidor

1. Usar PHP 8.2+, Composer, PostgreSQL y un servidor web con HTTPS.
2. Ejecutar `composer install --no-dev --optimize-autoloader`.
3. Copiar `.env.production.example` a `.env` y completar secretos.
4. Ejecutar `php artisan key:generate` una sola vez.
5. Ejecutar `php artisan migrate --force`.
6. Ejecutar `php artisan storage:link` si se habilitan archivos públicos.
7. Ejecutar `php artisan config:cache` y `php artisan route:cache`.
8. Ejecutar un worker permanente: `php artisan queue:work --tries=3`.

## Seguridad mínima

- Mantener `APP_DEBUG=false`.
- No usar las credenciales demo en producción.
- Activar HTTPS y cookies seguras.
- Configurar backups diarios de PostgreSQL.
- Restringir el acceso al archivo `.env`.
- Configurar monitoreo de errores y espacio en disco.

## Suscripciones

El registro crea una solicitud pendiente. El administrador general debe activar la suscripción hasta que se conecte una pasarela de pagos con sus webhooks.
