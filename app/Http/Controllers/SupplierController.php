<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index(Request $request)
    {
        $suppliers = Supplier::where('company_id', $this->company()->id)->when($request->search, fn ($q, $s) => $q->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('document_number', 'like', "%{$s}%")))->orderBy('name')->paginate(15)->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create', ['supplier' => null]);
    }

    public function store(Request $request)
    {
        $this->company()->suppliers()->create($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Proveedor creado correctamente.');
    }

    public function edit(Supplier $supplier)
    {
        abort_unless($supplier->company_id === $this->company()->id, 404);

        return view('suppliers.create', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        abort_unless($supplier->company_id === $this->company()->id, 404);
        $supplier->update($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Proveedor actualizado.');
    }

    public function destroy(Supplier $supplier)
    {
        abort_unless($supplier->company_id === $this->company()->id, 404);
        $supplier->update(['active' => false]);

        return back()->with('success', 'Proveedor desactivado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate(['name' => ['required', 'string', 'max:150'], 'document_type' => ['nullable', 'string', 'max:10'], 'document_number' => ['nullable', 'string', 'max:20'], 'email' => ['nullable', 'email'], 'phone' => ['nullable', 'string', 'max:30'], 'address' => ['nullable', 'string', 'max:200'], 'credit_limit' => ['nullable', 'numeric', 'min:0']]);
    }
}
