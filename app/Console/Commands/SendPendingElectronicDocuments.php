<?php

namespace App\Console\Commands;

use App\Models\ElectronicDocument;
use App\Services\HttpElectronicInvoicingProvider;
use Illuminate\Console\Command;

class SendPendingElectronicDocuments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'electronic-documents:send-pending {--limit=50}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía documentos electrónicos pendientes al proveedor configurado.';

    /**
     * Execute the console command.
     */
    public function handle(HttpElectronicInvoicingProvider $provider): int
    {
        $documents = ElectronicDocument::with('items')->where('status', 'pending')->limit((int) $this->option('limit'))->get();
        foreach ($documents as $document) {
            try {
                $provider->send($document);
                $this->info("Enviado {$document->series}-{$document->correlative}");
            } catch (\Throwable $exception) {
                $document->update(['status' => 'error', 'error_message' => $exception->getMessage()]);
                $this->error("Error {$document->id}: {$exception->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
