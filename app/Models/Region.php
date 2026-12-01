<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Commune;

class Region extends Model
{

    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name'
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function communes()
    {
        return $this->hasMany(Commune::class);
    }

}
