<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subTheme extends Model
{
    protected $table = 'sub_theme';

    protected $fillable = [
        'slug',
        'name',
        'theme_id',
    ];

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }
     public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}
