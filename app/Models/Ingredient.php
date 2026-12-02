<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = ['user_id', 'name', 'unit', 'stock', 'min_stock', 'cost_per_unit'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_ingredient')
            ->withPivot('quantity');
    }
}