<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'quantity',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function statusLabel(): string
    {
        return match (true) {
            $this->quantity <= 0 => 'Hết hàng',
            $this->quantity < 5 => 'Sắp hết hàng',
            default => 'Còn hàng',
        };
    }

    public function statusClass(): string
    {
        return match (true) {
            $this->quantity <= 0 => 'danger',
            $this->quantity < 5 => 'warning',
            default => 'success',
        };
    }
}
