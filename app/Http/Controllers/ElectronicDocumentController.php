<?php

namespace App\Http\Controllers;

use App\Models\ElectronicDocument;
use App\Models\Sale;
use App\Services\ElectronicDocumentService;
use App\Services\HttpElectronicInvoicingProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ElectronicDocumentController extends Controller
{
    public function index(Request $request)
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        $documents = ElectronicDocument::where('company_id', $company->id)->when($request->status, fn ($query, $status) => $query->where('status', $status))->with('customer')->latest()->paginate(20)->withQueryString();

        return view('electronic-documents.index', compact('documents'));
    }

    public function queue(Request $request, Sale $sale, ElectronicDocumentService $service)
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        $sale = Sale::where('company_id', $company->id)->with(['items.product', 'customer'])->findOrFail($sale->id);
        $documents = $company->settings()->where('key', 'documents')->first()?->value ?? [];
        $isInvoice = $sale->customer && (strtoupper((string) $sale->customer->document_type) === 'RUC' || preg_match('/^\d{11}$/', (string) $sale->customer->document_number));
        $documentType = $isInvoice ? '01' : '03';
        $series = $isInvoice ? ($documents['invoice_series'] ?? 'F001') : ($documents['receipt_series'] ?? 'B001');

        $service->queueFromSale($sale, $documentType, strtoupper($series));

        return back()->with('success', 'Comprobante agregado a la cola de emisión.');
    }

    public function send(ElectronicDocument $document, HttpElectronicInvoicingProvider $provider)
    {
        $company = Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
        abort_unless($document->company_id === $company->id && in_array($document->status, ['pending', 'error'], true), 404);
        try {
            $provider->send($document->load('items'));

            return back()->with('success', 'Documento enviado al proveedor.');
        } catch (\Throwable $exception) {
            $document->update(['status' => 'error', 'error_message' => $exception->getMessage()]);

            return back()->withErrors(['document' => $exception->getMessage()]);
        }
    }
}
