<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index(Request $request)
    {
        $company = $this->company();
        $sales = $company->sales()->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->with(['customer', 'electronicDocuments'])->when($request->search, fn ($query, $search) => $query->where('number', 'like', "%{$search}%"))->when($request->date, fn ($query, $date) => $query->whereDate('sold_at', $date))->latest('sold_at')->paginate(20)->withQueryString();
        $documents = $company->settings()->where('key', 'documents')->first()?->value ?? [];

        return view('sales.index', compact('sales', 'documents'));
    }

    public function create()
    {
        $company = $this->company();

        return view('sales.create', ['products' => Product::where('company_id', $company->id)->where('active', true)->orderBy('name')->get(), 'customers' => Customer::where('company_id', $company->id)->where('active', true)->orderBy('name')->get(), 'warehouses' => Warehouse::where('company_id', $company->id)->where('branch_id', session('branch_id'))->where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request, SaleService $service)
    {
        $data = $request->validate(['warehouse_id' => ['required', 'integer'], 'customer_id' => ['nullable', 'integer'], 'product_id' => ['required', 'array', 'min:1'], 'product_id.*' => ['required', 'integer'], 'quantity' => ['required', 'array'], 'quantity.*' => ['required', 'numeric', 'min:.001'], 'unit_price' => ['nullable', 'array'], 'unit_price.*' => ['nullable', 'numeric', 'min:0'], 'payment_method' => ['required', 'in:cash,transfer,card,credit'], 'payment_amount' => ['required', 'numeric', 'min:0']]);
        $company = $this->company();
        $products = Product::where('company_id', $company->id)->whereIn('id', $data['product_id'])->get()->keyBy('id');
        $items = collect($data['product_id'])->map(fn ($id, $index) => ['product' => $products->get($id), 'quantity' => $data['quantity'][$index], 'unit_price' => $data['unit_price'][$index] ?? null])->all();
        $warehouse = Warehouse::where('company_id', $company->id)->where('branch_id', session('branch_id'))->findOrFail($data['warehouse_id']);
        $customer = ! empty($data['customer_id']) ? Customer::where('company_id', $company->id)->findOrFail($data['customer_id']) : null;
        $cashRegister = null;
        if ($data['payment_method'] === 'cash') {
            $cashRegister = CashRegister::where('company_id', $company->id)->where('warehouse_id', $warehouse->id)->where('user_id', Auth::id())->where('status', 'open')->latest()->first();
            if (! $cashRegister) {
                return back()->withErrors(['payment_method' => 'Debes abrir la caja de esta sucursal antes de registrar una venta en efectivo.'])->withInput();
            }
        }
        $taxRate = (float) ($company->settings()->where('key', 'tax')->first()?->value['igv_rate'] ?? 0);
        $service->create($company, $warehouse, $items, [['method' => $data['payment_method'], 'amount' => $data['payment_amount']]], Auth::user(), $customer, $cashRegister, $taxRate);

        return redirect()->route('sales.create')->with('success', 'Venta registrada correctamente.');
    }
}
