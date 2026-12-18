<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::where('company_id', $this->company()->id)->when($request->search, fn ($query, $search) => $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%")))->with('category')->orderBy('name')->paginate(15)->withQueryString();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create', ['categories' => Category::where('company_id', $this->company()->id)->where('active', true)->orderBy('name')->get(), 'units' => Unit::where('company_id', $this->company()->id)->where('active', true)->orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $company = $this->company();
        $company->products()->create($this->validated($request, $company));

        return redirect()->route('products.index')->with('success', 'Producto creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        abort_unless($product->company_id === $this->company()->id, 404);

        return view('products.edit', ['product' => $product, 'categories' => Category::where('company_id', $product->company_id)->where('active', true)->orderBy('name')->get(), 'units' => Unit::where('company_id', $product->company_id)->where('active', true)->orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $company = $this->company();
        abort_unless($product->company_id === $company->id, 404);
        $product->update($this->validated($request, $company, $product));

        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        abort_unless($product->company_id === $this->company()->id, 404);
        $product->update(['active' => false]);

        return redirect()->route('products.index')->with('success', 'Producto desactivado.');
    }

    private function validated(Request $request, Company $company, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->where(fn ($query) => $query->where('company_id', $company->id))->ignore($product?->id)],
            'barcode' => ['nullable', 'string', 'max:80', Rule::unique('products', 'barcode')->where(fn ($query) => $query->where('company_id', $company->id))->ignore($product?->id)],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where(fn ($query) => $query->where('company_id', $company->id))],
            'unit_id' => ['nullable', Rule::exists('units', 'id')->where(fn ($query) => $query->where('company_id', $company->id))],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['nullable', 'numeric', 'min:0'],
            'max_stock' => ['nullable', 'numeric', 'min:0'],
            'has_lots' => ['boolean'], 'has_expiration' => ['boolean'], 'active' => ['boolean'],
        ]);
    }
}
