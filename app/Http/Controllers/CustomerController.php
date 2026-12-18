<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index(Request $request)
    {
        $customers = Customer::where('company_id', $this->company()->id)->when($request->search, fn ($q, $s) => $q->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('document_number', 'like', "%{$s}%")))->orderBy('name')->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create', ['customer' => null]);
    }

    public function store(Request $request)
    {
        $this->company()->customers()->create($this->validated($request));

        return redirect()->route('customers.index')->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Customer $customer)
    {
        abort_unless($customer->company_id === $this->company()->id, 404);

        return view('customers.create', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        abort_unless($customer->company_id === $this->company()->id, 404);
        $customer->update($this->validated($request));

        return redirect()->route('customers.index')->with('success', 'Cliente actualizado.');
    }

    public function destroy(Customer $customer)
    {
        abort_unless($customer->company_id === $this->company()->id, 404);
        $customer->update(['active' => false]);

        return back()->with('success', 'Cliente desactivado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate(['name' => ['required', 'string', 'max:150'], 'document_type' => ['nullable', 'string', 'max:10'], 'document_number' => ['nullable', 'string', 'max:20'], 'email' => ['nullable', 'email'], 'phone' => ['nullable', 'string', 'max:30'], 'credit_limit' => ['nullable', 'numeric', 'min:0']]);
    }
}
