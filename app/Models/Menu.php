<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    public const TYPES = [
        'Signature Coffee' => 'Signature Coffee',
        'Manual Brew'      => 'Manual Brew',
        'Non-Coffee'       => 'Non-Coffee',
        'Pastry & Snack'   => 'Pastry & Snack',
        'Main Course'      => 'Main Course',
    ];

    protected $fillable = [
        'outlet_id',
        'supplier_id',
        'code',
        'name',
        'type',
        'price',
        'stock',
        'image',
        'description',
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return is_dir(public_path('storage'))
            ? asset('storage/' . $this->image)
            : route('media.show', ['path' => $this->image]);
    }
}
