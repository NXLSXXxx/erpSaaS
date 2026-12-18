<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ElectronicDocument;
use App\Services\ElectronicDocumentService;
use App\Services\SaleReturnService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleReturnController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $returns = $this->company()->saleReturns()->with('sale')->latest()->paginate(20);

        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        $sales = $this->company()->sales()->with('items.product')->latest('sold_at')->limit(30)->get();

        return view('returns.create', compact('sales'));
    }

    public function store(Request $request, SaleReturnService $service)
    {
        $data = $request->validate(['sale_id' => ['required', 'integer'], 'product_id' => ['required', 'integer'], 'quantity' => ['required', 'numeric', 'min:.001'], 'reason' => ['nullable', 'string', 'max:200']]);
        $company = $this->company();
        $sale = $company->sales()->findOrFail($data['sale_id']);
        $service->create($company, $sale, [['product_id' => $data['product_id'], 'quantity' => $data['quantity']]], Auth::user(), $data['reason'] ?? null);

        return redirect()->route('returns.index')->with('success', 'Devolución registrada y stock restaurado.');
    }

    public function queueElectronicDocument(int $return, ElectronicDocumentService $service)
    {
        $company = $this->company();
        $saleReturn = $company->saleReturns()->with('sale')->findOrFail($return);
        $reference = ElectronicDocument::where('company_id', $company->id)->where('sale_id', $saleReturn->sale_id)->whereIn('document_type', ['01', '03'])->where('status', 'accepted')->latest()->firstOrFail();
        $series = $reference->document_type === '01' ? 'FC01' : 'BC01';
        $service->queueFromReturn($saleReturn, $reference, $series);

        return back()->with('success', 'Nota de crédito agregada a la cola de emisión.');
    }
}
