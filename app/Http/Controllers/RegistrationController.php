<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Plan;
use App\Models\User;
use App\Services\CompanyRoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register', ['plans' => Plan::where('active', true)->orderBy('monthly_price')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'company_name' => ['required', 'string', 'max:150'],
            'legal_name' => ['nullable', 'string', 'max:180'],
            'tax_id' => ['nullable', 'string', 'size:11', Rule::unique('companies', 'tax_id')],
            'plan_id' => ['required', Rule::exists('plans', 'id')->where(fn ($query) => $query->where('active', true))],
        ]);

        [$user, $company, $branch] = DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
            $company = Company::create(['name' => $data['company_name'], 'legal_name' => $data['legal_name'] ?? null, 'tax_id' => $data['tax_id'] ?? null, 'slug' => Str::slug($data['company_name']).'-'.Str::lower(Str::random(5))]);
            $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
            $company->settings()->createMany([
                ['key' => 'tax', 'value' => ['igv_rate' => 18]],
                ['key' => 'documents', 'value' => ['invoice_series' => 'F001', 'receipt_series' => 'B001']],
                ['key' => 'branding', 'value' => ['logo_url' => null]],
            ]);
            $branch = $company->branches()->create(['name' => 'Sucursal principal', 'code' => 'PRINCIPAL', 'is_main' => true, 'active' => true]);
            $company->warehouses()->create(['branch_id' => $branch->id, 'name' => 'Almacén principal', 'code' => 'PRINCIPAL', 'is_default' => true, 'active' => true]);
            $company->subscriptions()->create(['plan_id' => $data['plan_id'], 'status' => 'pending', 'starts_at' => now()]);
            app(CompanyRoleService::class)->provision($company);

            return [$user, $company, $branch];
        });

        return redirect()->route('login')->with('success', 'Solicitud recibida. El administrador revisará tu plan antes de activar el acceso.');
    }
}
