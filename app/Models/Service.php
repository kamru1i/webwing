<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'short_description',
        'description',
        'features',
        'process_steps',
        'tech_stack',
        'starting_scope',
        'icon_path',
        'image_path',
        'portfolio_image_1',
        'portfolio_image_2',
        'accent_color_class',
        'display_order',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'process_steps' => 'array',
            'tech_stack' => 'array',
            'is_featured' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('id');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
