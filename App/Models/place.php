<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class place extends Model
{
    
 // Table name (because it's NOT plural)
    protected $table = 'places';

    protected $fillable = [
        'slug',
        'name',
        'continent_id',
        'image',
        'ispopuler',
    ];
    public function continent()
    {
        return $this->belongsTo(Continent::class);
    }
    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}
