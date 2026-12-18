<?php

namespace App\Services;

use App\Models\ElectronicDocument;
use App\Models\Sale;
use App\Models\SaleReturn;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ElectronicDocumentService
{
    public function queueFromSale(Sale $sale, string $documentType = '03', string $series = 'B001'): ElectronicDocument
    {
        if (! in_array($documentType, ['01', '03', '07', '08'], true)) {
            throw ValidationException::withMessages(['document_type' => 'Tipo de comprobante no soportado.']);
        }

        $existing = ElectronicDocument::where('company_id', $sale->company_id)
            ->where('sale_id', $sale->id)
            ->where('document_type', $documentType)
            ->whereIn('status', ['pending', 'sent', 'accepted'])
            ->first();

        if ($existing) {
            return $existing->load('items');
        }

        return DB::transaction(function () use ($sale, $documentType, $series) {
            $next = (int) ElectronicDocument::where('company_id', $sale->company_id)->where('document_type', $documentType)->where('series', $series)->lockForUpdate()->max('correlative') + 1;
            $document = ElectronicDocument::create(['company_id' => $sale->company_id, 'sale_id' => $sale->id, 'customer_id' => $sale->customer_id, 'document_type' => $documentType, 'series' => $series, 'correlative' => $next, 'status' => 'pending']);
            foreach ($sale->items as $item) {
                $document->items()->create(['product_id' => $item->product_id, 'description' => $item->product->name, 'quantity' => $item->quantity, 'unit_price' => $item->unit_price, 'tax' => $item->tax, 'total' => $item->total]);
            }

            return $document->load('items');
        });
    }

    public function queueFromReturn(SaleReturn $return, ElectronicDocument $reference, string $series = 'BC01'): ElectronicDocument
    {
        if ($reference->company_id !== $return->company_id || $reference->sale_id !== $return->sale_id || $reference->status !== 'accepted') {
            throw ValidationException::withMessages(['document' => 'La devolución debe relacionarse con un comprobante aceptado de la venta.']);
        }

        $existing = ElectronicDocument::where('sale_return_id', $return->id)
            ->where('document_type', '07')
            ->whereIn('status', ['pending', 'sent', 'accepted'])
            ->first();

        if ($existing) {
            return $existing->load('items');
        }

        return DB::transaction(function () use ($return, $reference, $series) {
            $next = (int) ElectronicDocument::where('company_id', $return->company_id)->where('document_type', '07')->where('series', $series)->lockForUpdate()->max('correlative') + 1;
            $document = ElectronicDocument::create([
                'company_id' => $return->company_id,
                'sale_id' => $return->sale_id,
                'sale_return_id' => $return->id,
                'customer_id' => $reference->customer_id,
                'reference_document_id' => $reference->id,
                'document_type' => '07',
                'series' => $series,
                'correlative' => $next,
                'status' => 'pending',
                'note_reason' => $return->reason ?: 'Devolución de productos',
            ]);
            foreach ($return->items()->with('product')->get() as $item) {
                $document->items()->create(['product_id' => $item->product_id, 'description' => $item->product->name, 'quantity' => $item->quantity, 'unit_price' => $item->unit_price, 'tax' => 0, 'total' => $item->total]);
            }

            return $document->load('items');
        });
    }
}
