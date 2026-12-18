<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $companyId = (int) $request->session()->get('company_id');
        $user = $request->user();
        $company = $user?->is_platform_admin
            ? Company::where('active', true)->find($companyId)
            : $user?->companies()->wherePivot('active', true)->whereKey($companyId)->first();

        abort_unless($company, 403, 'La empresa activa ya no está disponible para este usuario.');

        $branches = $user->accessibleBranches($company);
        $branchId = (int) $request->session()->get('branch_id');
        if (! $branches->contains('id', $branchId)) {
            $request->session()->put('branch_id', $branches->first()?->id);
        }

        return $next($request);
    }
}
