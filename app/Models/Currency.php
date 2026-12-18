<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = ['code', 'name', 'symbol', 'rate', 'decimals', 'is_active', 'is_default', 'sort_order'];

    protected function casts(): array
    {
        return ['rate' => 'float', 'is_active' => 'boolean', 'is_default' => 'boolean'];
    }
}
