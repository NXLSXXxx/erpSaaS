<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SystemCheck extends Command
{
    protected $signature = 'system:check {--production : Aplica las validaciones estrictas de producción}';

    protected $description = 'Revisa la configuración necesaria para ejecutar el ERP.';

    public function handle(): int
    {
        $production = $this->option('production') || app()->environment('production');
        $checks = [
            ['APP_KEY configurada', (bool) config('app.key'), 'Genera una clave con php artisan key:generate.'],
            ['APP_DEBUG desactivado', ! config('app.debug'), 'En producción debe ser false.'],
            ['Base de datos preparada', ! $production || config('database.default') !== 'sqlite', 'Usa PostgreSQL en producción.'],
            ['Cola asíncrona', ! $production || config('queue.default') !== 'sync', 'Configura QUEUE_CONNECTION=database o redis.'],
            ['Correo SMTP', ! $production || (bool) config('mail.mailers.smtp.host'), 'Completa MAIL_HOST y las credenciales SMTP.'],
            ['Pasarela de pagos', ! $production || ((bool) env('PAYMENTS_PUBLIC_KEY') && (bool) env('PAYMENTS_SECRET_KEY') && (bool) env('PAYMENTS_WEBHOOK_SECRET')), 'Completa las claves de la pasarela y webhook.'],
            ['Facturación electrónica', ! $production || ((bool) config('services.electronic_invoicing.url') && (bool) config('services.electronic_invoicing.token')), 'Completa ELECTRONIC_INVOICING_URL y TOKEN.'],
            ['Almacenamiento escribible', is_writable(storage_path()), 'Revisa permisos de storage/.'],
        ];
        $failed = 0;

        $this->line('ERP Perú Cloud · revisión de configuración');
        foreach ($checks as [$label, $ok, $hint]) {
            if ($ok) {
                $this->info("OK   {$label}");
            } else {
                $failed++;
                $this->warn("FALTA {$label} — {$hint}");
            }
        }

        if ($failed === 0) {
            $this->info('Configuración completa para el entorno revisado.');

            return self::SUCCESS;
        }

        $this->line("Pendientes detectados: {$failed}.");

        return $production ? self::FAILURE : self::SUCCESS;
    }
}
