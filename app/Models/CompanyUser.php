<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyUser extends Model
{
    protected $table = 'company_users';

    protected $fillable = ['company_id', 'branch_id', 'user_id', 'role_id', 'is_owner', 'active'];

    protected function casts(): array
    {
        return ['is_owner' => 'boolean', 'active' => 'boolean'];
    }
}
