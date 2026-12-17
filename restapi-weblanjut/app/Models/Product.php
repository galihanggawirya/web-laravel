<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];

    #[Override]
    protected function casts(): array
    {
        return [
            'price' => 'decimal:0',
            'stock' => 'integer',
        ];
    }
}
