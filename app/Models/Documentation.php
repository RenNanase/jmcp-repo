<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documentation extends Model
{
    use HasFactory;

    protected $table = 'documentation';

    protected $fillable = [
        'project_id',
        'title',
        'content',
        'section',
        'sort_order',
        'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeBySection($query, $section)
    {
        return $query->where('section', $section);
    }
}
