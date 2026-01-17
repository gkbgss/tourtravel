<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class theme extends Model
{
    
    use HasFactory;

    // Table name (because it's NOT plural)
    protected $table = 'theme';

    protected $fillable = [
        'slug',
        'name',
        'image',
        
    ];
  

}
