<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\CompanyRoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Auth::user()->is_platform_admin ? Company::orderBy('name')->get() : Auth::user()->companies()->wherePivot('active', true)->orderBy('name')->get();

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'legal_name' => ['nullable', 'string', 'max:180'],
            'tax_id' => ['nullable', 'string', 'size:11', Rule::unique('companies', 'tax_id')],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $company = DB::transaction(function () use ($data) {
            $company = Company::create($data + ['slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(5))]);
            $company->users()->attach(Auth::id(), ['is_owner' => true, 'active' => true]);
            $company->settings()->createMany([
                ['key' => 'tax', 'value' => ['igv_rate' => 18]],
                ['key' => 'documents', 'value' => ['invoice_series' => 'F001', 'receipt_series' => 'B001']],
                ['key' => 'branding', 'value' => ['logo_url' => null]],
            ]);
            app(CompanyRoleService::class)->provision($company);
            $branch = $company->branches()->create(['name' => 'Sucursal principal', 'code' => 'PRINCIPAL', 'is_main' => true, 'active' => true]);
            $company->warehouses()->create(['branch_id' => $branch->id, 'name' => 'Almacén principal', 'code' => 'PRINCIPAL', 'is_default' => true, 'active' => true]);

            return $company;
        });

        $request->session()->put('company_id', $company->id);
        $request->session()->put('branch_id', $company->branches()->where('active', true)->value('id'));

        return redirect()->route('dashboard')->with('success', 'Empresa creada y seleccionada correctamente.');
    }
}
