<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
    ];
    public function inventories()
        {
            return $this->hasMany(Inventory::class);
        }

    public function searches()
    {
        return $this->hasMany(ProductSearch::class);
    }
}
