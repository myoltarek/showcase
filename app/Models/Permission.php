<?php

namespace App\Models;

use App\Models\Role;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'module_id',
        'name',
        'slug'
    ];

    public function roles(){
        return $this->belongsToMany(Role::class);
    }

    public function module(){
        return $this->belongsTo(Module::class);
    }
}
