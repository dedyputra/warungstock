<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warung extends Model
{

    protected $fillable = ['nama', 'slug'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
