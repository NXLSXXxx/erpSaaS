<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CompanyUserController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $company = $this->company();

        return view('company-users.index', ['company' => $company, 'members' => $company->users()->withPivot(['role_id', 'branch_id', 'active', 'is_owner'])->get(), 'roles' => $company->roles()->orderBy('name')->get(), 'branches' => $company->branches()->where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $plan = Auth::user()->activePlan($company->id);
        if ($plan?->max_users !== null && $company->users()->wherePivot('active', true)->count() >= $plan->max_users) {
            return back()->withErrors(['email' => "El plan {$plan->name} permite hasta {$plan->max_users} usuario(s) activos."])->withInput();
        }
        $data = $request->validate(['name' => ['nullable', 'string', 'max:120'], 'email' => ['required', 'email'], 'password' => ['nullable', 'string', 'min:8'], 'role_id' => ['nullable', Rule::exists('roles', 'id')->where(fn ($query) => $query->where('company_id', $company->id))], 'branch_id' => ['nullable', Rule::exists('branches', 'id')->where(fn ($query) => $query->where('company_id', $company->id))]]);
        $user = User::where('email', $data['email'])->first();
        if (! $user && (! $data['name'] || ! $data['password'])) {
            return back()->withErrors(['name' => 'Para crear un usuario nuevo debes indicar nombre y contraseña.'])->withInput();
        }
        if (! $user) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
        }
        $company->users()->syncWithoutDetaching([$user->id => ['role_id' => $data['role_id'] ?? null, 'branch_id' => $data['branch_id'] ?? null, 'is_owner' => false, 'active' => true]]);

        return back()->with('success', 'Usuario creado y asignado a la empresa.');
    }

    public function update(Request $request, User $user)
    {
        $company = $this->company();
        $member = $company->users()->whereKey($user->id)->firstOrFail();
        $data = $request->validate(['role_id' => ['nullable', Rule::exists('roles', 'id')->where(fn ($query) => $query->where('company_id', $company->id))], 'branch_id' => ['nullable', Rule::exists('branches', 'id')->where(fn ($query) => $query->where('company_id', $company->id))], 'active' => ['boolean']]);
        if ($member->pivot->is_owner && ! $request->boolean('active')) {
            return back()->withErrors(['active' => 'El propietario no puede desactivarse.']);
        }
        $company->users()->updateExistingPivot($user->id, ['role_id' => $data['role_id'] ?? null, 'branch_id' => $data['branch_id'] ?? null, 'active' => $request->boolean('active')]);

        return back()->with('success', 'Permisos y sucursal del usuario actualizados.');
    }
}
