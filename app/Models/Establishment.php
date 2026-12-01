<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SuspectCase;
use App\Models\Commune;
use App\Models\User;

class Establishment extends Model
{
    protected $fillable = [
        // 'id','name','type','deis','commune_id'
        'id',
        'name',
        'alias',
        'type',
        'old_code_deis',
        'new_code_deis',
        'service',
        'dependency',//'comuna','commune_code_deis',
        'commune_id'
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];


    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    /*public function suspectCases() {
        return $this->hasMany(SuspectCase::class);
    }*/

    /**
     * The user that belong to the establishment.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }


    protected $table = 'establishments';
}
