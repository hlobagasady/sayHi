<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'url',
        'github_url', 'tech_stack', 'category',
        'is_featured', 'order'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    // Helper: tech_stack jadi array
    public function getTechStackArrayAttribute(): array
    {
        return $this->tech_stack
            ? array_map('trim', explode(',', $this->tech_stack))
            : [];
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->orderBy('order');
    }
}