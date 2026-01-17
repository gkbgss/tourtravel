<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class listing extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function continent()
{
    return $this->belongsTo(Continent::class);
}

public function country()
{
    return $this->belongsTo(Country::class);
}

public function theme()
{
    return $this->belongsTo(Theme::class);
}

public function subTheme()
{
    return $this->belongsTo(SubTheme::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
}
public function place()
{
    return $this->belongsTo(Place::class);
}

}