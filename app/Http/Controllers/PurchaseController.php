<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index(Request $request)
    {
        $purchases = $this->company()->purchases()->whereHas('warehouse', fn ($query) => $query->where('branch_id', session('branch_id')))->with('supplier')->when($request->search, fn ($query, $search) => $query->where('number', 'like', "%{$search}%"))->when($request->date, fn ($query, $date) => $query->whereDate('received_at', $date))->latest('received_at')->paginate(20)->withQueryString();

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $company = $this->company();

        return view('purchases.create', ['products' => Product::where('company_id', $company->id)->where('active', true)->orderBy('name')->get(), 'suppliers' => Supplier::where('company_id', $company->id)->where('active', true)->orderBy('name')->get(), 'warehouses' => Warehouse::where('company_id', $company->id)->where('branch_id', session('branch_id'))->where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request, PurchaseService $service)
    {
        $data = $request->validate(['warehouse_id' => ['required', 'integer'], 'supplier_id' => ['required', 'integer'], 'product_id' => ['required', 'array', 'min:1'], 'product_id.*' => ['required', 'integer'], 'quantity' => ['required', 'array'], 'quantity.*' => ['required', 'numeric', 'min:.001'], 'unit_cost' => ['required', 'array'], 'unit_cost.*' => ['required', 'numeric', 'min:0'], 'payment_method' => ['required', 'in:cash,transfer,card,credit'], 'payment_amount' => ['required', 'numeric', 'min:0']]);
        $company = $this->company();
        $products = Product::where('company_id', $company->id)->whereIn('id', $data['product_id'])->get()->keyBy('id');
        $items = collect($data['product_id'])->map(fn ($id, $index) => ['product' => $products->get($id), 'quantity' => $data['quantity'][$index], 'unit_cost' => $data['unit_cost'][$index]])->all();
        $warehouse = Warehouse::where('company_id', $company->id)->where('branch_id', session('branch_id'))->findOrFail($data['warehouse_id']);
        $supplier = Supplier::where('company_id', $company->id)->findOrFail($data['supplier_id']);
        $cashRegister = null;
        if ($data['payment_method'] === 'cash') {
            $cashRegister = CashRegister::where('company_id', $company->id)->where('warehouse_id', $warehouse->id)->where('user_id', Auth::id())->where('status', 'open')->latest()->first();
            if (! $cashRegister) {
                return back()->withErrors(['payment_method' => 'Debes abrir la caja de esta sucursal antes de pagar una compra en efectivo.'])->withInput();
            }
        }
        $taxRate = (float) ($company->settings()->where('key', 'tax')->first()?->value['igv_rate'] ?? 0);
        $service->receive($company, $warehouse, $supplier, $items, [['method' => $data['payment_method'], 'amount' => $data['payment_amount']]], Auth::user(), [], $taxRate, $cashRegister);

        return redirect()->route('purchases.create')->with('success', 'Compra recibida correctamente.');
    }
}
