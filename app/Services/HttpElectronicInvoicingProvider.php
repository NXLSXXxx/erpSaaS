<?php

namespace App\Services;

use App\Contracts\ElectronicInvoicingProvider;
use App\Models\ElectronicDocument;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HttpElectronicInvoicingProvider implements ElectronicInvoicingProvider
{
    public function send(ElectronicDocument $document): ElectronicDocument
    {
        $url = config('services.electronic_invoicing.url');
        $token = config('services.electronic_invoicing.token');
        if (! $url || ! $token) {
            throw new RuntimeException('Faltan ELECTRONIC_INVOICING_URL y ELECTRONIC_INVOICING_TOKEN.');
        }
        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->retry(2, 200)
            ->post($url, [
                'document_type' => $document->document_type,
                'series' => $document->series,
                'correlative' => $document->correlative,
                'company_id' => $document->company_id,
                'customer_id' => $document->customer_id,
                'reference_document_id' => $document->reference_document_id,
                'note_reason' => $document->note_reason,
                'items' => $document->items->map(fn ($item) => ['description' => $item->description, 'quantity' => $item->quantity, 'unit_price' => $item->unit_price, 'tax' => $item->tax, 'total' => $item->total])->values(),
            ]);
        $response->throw();
        $payload = $response->json();
        $status = $payload['status'] ?? 'sent';
        if (! in_array($status, ['sent', 'accepted', 'rejected'], true)) {
            throw new RuntimeException('El proveedor devolvió un estado no válido.');
        }

        $document->update(['status' => $status, 'provider' => config('services.electronic_invoicing.provider'), 'provider_id' => $payload['id'] ?? null, 'xml_content' => $payload['xml'] ?? null, 'cdr_content' => $payload['cdr'] ?? null, 'sent_at' => now(), 'accepted_at' => $status === 'accepted' ? now() : null, 'error_message' => $status === 'rejected' ? ($payload['message'] ?? 'Documento rechazado por el proveedor.') : null]);

        return $document->fresh();
    }
}
