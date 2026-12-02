<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['user_id', 'name', 'price'];

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'menu_ingredient')
            ->withPivot('quantity');
    }
}