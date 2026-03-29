<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'description', 'price', 'category', 'is_available'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean', 'price' => 'decimal:2'];
    }
}
