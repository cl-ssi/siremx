<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Establishment;
use App\Models\Region;

class Commune extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'code_deis',
        'region_id'
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function establishments()
    {
        return $this->hasMany(Establishment::class);
    }
}
