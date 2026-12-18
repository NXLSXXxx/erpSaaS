<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Permission;

class CompanyRoleService
{
    public function provision(Company $company): void
    {
        $permissions = Permission::pluck('id', 'slug');
        $roles = [
            'administrador' => ['name' => 'Administrador', 'description' => 'Acceso completo al sistema.', 'permissions' => $permissions->keys()->all()],
            'vendedor' => ['name' => 'Vendedor', 'description' => 'Registra ventas y consulta clientes.', 'permissions' => ['dashboard.view', 'sales.create', 'customers.manage']],
            'almacen' => ['name' => 'Almacén', 'description' => 'Gestiona productos e inventario.', 'permissions' => ['dashboard.view', 'products.manage']],
            'compras' => ['name' => 'Compras', 'description' => 'Gestiona proveedores y compras.', 'permissions' => ['dashboard.view', 'purchases.manage', 'suppliers.manage']],
        ];

        foreach ($roles as $slug => $definition) {
            $role = $company->roles()->updateOrCreate(['slug' => $slug], ['name' => $definition['name'], 'description' => $definition['description']]);
            $role->permissions()->sync(collect($definition['permissions'])->map(fn (string $permission) => $permissions->get($permission))->filter()->values());
        }
    }
}
