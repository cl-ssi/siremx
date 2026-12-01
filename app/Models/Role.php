<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\RolePermission;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    public function rolePermissions()
    {
        return $this->belongsTo(RolePermission::class);
    }
}
