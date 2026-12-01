<?php

namespace App\Models;
use App\Models\Permission;
use App\Models\Role;


use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'roles_permissions';

    protected $fillable = [
        'role_id',
        'permission_id'
    ];

    public $timestamps = false;

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
    public function roles()
    {
        return $this->hasMany(Role::class);
    }
}
