<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CompanySettingsController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function edit()
    {
        $company = $this->company();
        $settings = $company->settings()->whereIn('key', ['tax', 'documents', 'branding'])->get()->mapWithKeys(fn ($setting) => [$setting->key => $setting->value ?? []]);

        return view('company-settings.edit', ['company' => $company, 'tax' => $settings['tax'] ?? [], 'documents' => $settings['documents'] ?? [], 'branding' => $settings['branding'] ?? []]);
    }

    public function update(Request $request)
    {
        $company = $this->company();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'legal_name' => ['nullable', 'string', 'max:180'],
            'tax_id' => ['nullable', 'string', 'size:11', Rule::unique('companies', 'tax_id')->ignore($company->id)],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'currency' => ['required', 'string', 'size:3'],
            'timezone' => ['required', 'timezone'],
            'igv_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'invoice_series' => ['required', 'string', 'max:10'],
            'receipt_series' => ['required', 'string', 'max:10'],
            'logo_url' => ['nullable', 'url', 'max:500'],
        ]);

        $company->update(collect($data)->only(['name', 'legal_name', 'tax_id', 'email', 'phone', 'currency', 'timezone'])->all());
        $company->settings()->updateOrCreate(['key' => 'tax'], ['value' => ['igv_rate' => (float) $data['igv_rate']]]);
        $company->settings()->updateOrCreate(['key' => 'documents'], ['value' => ['invoice_series' => $data['invoice_series'], 'receipt_series' => $data['receipt_series']]]);
        $company->settings()->updateOrCreate(['key' => 'branding'], ['value' => ['logo_url' => $data['logo_url'] ?? null]]);

        return back()->with('success', 'Configuración de la empresa actualizada.');
    }
}
