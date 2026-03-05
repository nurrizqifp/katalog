<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'thumbnail',
        'status',
        'target_url',
        'views',
    ];

    protected $casts = [
        'views' => 'integer',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function getStatusTagClass(): string
    {
        return match ($this->status) {
            'Aktif' => 'tag-active',
            'Segera Hadir' => 'tag-soon',
            default => 'tag-archived',
        };
    }
}
