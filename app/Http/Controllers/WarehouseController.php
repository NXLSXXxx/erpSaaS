<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $warehouses = $this->company()->warehouses()->with('branch')->orderBy('name')->get();

        return view('warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('warehouses.create', ['warehouse' => null, 'branches' => $this->company()->branches()->where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $company->warehouses()->create($this->validated($request, $company));

        return redirect()->route('warehouses.index')->with('success', 'Almacén creado correctamente.');
    }

    public function edit(Warehouse $warehouse)
    {
        abort_unless($warehouse->company_id === $this->company()->id, 404);

        return view('warehouses.create', ['warehouse' => $warehouse, 'branches' => $this->company()->branches()->where('active', true)->orderBy('name')->get()]);
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $company = $this->company();
        abort_unless($warehouse->company_id === $company->id, 404);
        $warehouse->update($this->validated($request, $company, $warehouse));

        return redirect()->route('warehouses.index')->with('success', 'Almacén actualizado.');
    }

    public function destroy(Warehouse $warehouse)
    {
        abort_unless($warehouse->company_id === $this->company()->id, 404);
        $warehouse->update(['active' => false]);

        return back()->with('success', 'Almacén desactivado.');
    }

    private function validated(Request $request, Company $company, ?Warehouse $warehouse = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:30', Rule::unique('warehouses', 'code')->where(fn ($query) => $query->where('company_id', $company->id))->ignore($warehouse?->id)],
            'branch_id' => ['nullable', Rule::exists('branches', 'id')->where(fn ($query) => $query->where('company_id', $company->id))],
            'address' => ['nullable', 'string', 'max:200'],
            'is_default' => ['boolean'],
        ]);
    }
}
