<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate(
            ['slug' => 'leads.manage'],
            ['name' => 'Gestionar leads', 'module' => 'crm']
        );

        $administratorRoleIds = DB::table('roles')
            ->where('slug', 'administrador')
            ->pluck('id');

        foreach ($administratorRoleIds as $roleId) {
            DB::table('permission_role')->insertOrIgnore([
                'permission_id' => $permission->id,
                'role_id' => $roleId,
            ]);
        }
    }

    public function down(): void
    {
        $permission = Permission::where('slug', 'leads.manage')->first();

        if (! $permission) {
            return;
        }

        DB::table('permission_role')->where('permission_id', $permission->id)->delete();
        $permission->delete();
    }
};
