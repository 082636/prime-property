<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_property',
        'group',
        'lebar',
        'panjang',
        'hadap',
        'tipe',
        'tingkat',
        'price',
        'carport',
        'status',
        'siap',
        'maps_link',
        'kawasan',
        'unit',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'hadap' => 'array',
            'kawasan' => 'array',
            'lebar' => 'decimal:2',
            'panjang' => 'decimal:2',
            'tingkat' => 'decimal:1',
            'price' => 'integer',
            'carport' => 'boolean',
            'featured' => 'boolean',
        ];
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }

    public function getThumbnailUrlAttribute(): string
    {
        $primary = $this->primaryImage;

        if ($primary) {
            return $primary->url();
        }

        $first = $this->images()->first();

        if ($first) {
            return $first->url();
        }

        return '';
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'In Stock');
    }
}
