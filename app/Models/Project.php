<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tags' => 'array',
        'stack' => 'array',
        'screenshots' => 'array',
        'demo_links' => 'array',
        'demo_steps' => 'array',
        'featured' => 'boolean',
        'is_case_study' => 'boolean',
        'published' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * Public-facing scope. Every query that renders to visitors must apply this so
     * scaffolded-but-incomplete case studies never leak. Admin queries omit it.
     */
    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeCaseStudies($query)
    {
        return $query->where('is_case_study', true);
    }

    public function scopeNotCaseStudies($query)
    {
        return $query->where('is_case_study', false);
    }
}
