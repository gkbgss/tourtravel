<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class continent extends Model
{
    
    use HasFactory;

    // Table name (because it's NOT plural)
    protected $table = 'continents';

    protected $fillable = [
        'slug',
        'name',
        'image',
        'back_image',
    ];

    public function places()
    {
        return $this->hasMany(place::class);
    }

}
