<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    public $table = 'roles';
    public $fillable = ['name', 'slug'];
    public $timestamps = true;
    public function users()
    {
        return $this->hasMany(User::class, 'role', 'slug');
    }
    
}
