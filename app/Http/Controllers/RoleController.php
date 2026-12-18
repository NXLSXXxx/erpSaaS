<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        return view('roles.index', [
            'roles' => $this->company()->roles()->with('permissions')->orderBy('name')->get(),
            'permissions' => Permission::orderBy('module')->orderBy('name')->get()->groupBy('module'),
        ]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $data = $this->validated($request, $company);
        $role = $company->roles()->create(['name' => $data['name'], 'slug' => Str::slug($data['name']), 'description' => $data['description'] ?? null]);
        $role->permissions()->sync($data['permission_ids'] ?? []);

        return back()->with('success', 'Rol creado correctamente.');
    }

    public function update(Request $request, Role $role)
    {
        $company = $this->company();
        $role = $company->roles()->whereKey($role->id)->firstOrFail();
        $data = $this->validated($request, $company, $role);
        $role->update(['name' => $data['name'], 'slug' => Str::slug($data['name']), 'description' => $data['description'] ?? null]);
        $role->permissions()->sync($data['permission_ids'] ?? []);

        return back()->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(Role $role)
    {
        $company = $this->company();
        $role = $company->roles()->whereKey($role->id)->firstOrFail();
        if ($company->users()->wherePivot('role_id', $role->id)->exists()) {
            return back()->withErrors(['role' => 'No puedes eliminar un rol que tiene usuarios asignados.']);
        }
        $role->delete();

        return back()->with('success', 'Rol eliminado correctamente.');
    }

    private function validated(Request $request, Company $company, ?Role $role = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->where(fn ($query) => $query->where('company_id', $company->id))->ignore($role?->id)],
            'description' => ['nullable', 'string', 'max:200'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', Rule::exists('permissions', 'id')],
        ]);
    }
}
