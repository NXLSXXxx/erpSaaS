<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyContextController extends Controller
{
    public function switch(Request $request)
    {
        $data = $request->validate(['company_id' => ['required', 'integer']]);
        $company = Auth::user()->is_platform_admin
            ? Company::where('active', true)->findOrFail($data['company_id'])
            : Auth::user()->companies()->wherePivot('active', true)->whereKey($data['company_id'])->firstOrFail();
        $request->session()->put('company_id', $company->id);
        $request->session()->put('branch_id', Auth::user()->firstAccessibleBranchId($company));

        return back()->with('success', 'Empresa activa actualizada.');
    }
}
