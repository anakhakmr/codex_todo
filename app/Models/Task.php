<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    public const CATEGORY_META = [
        'none' => ['label' => 'None', 'accent' => 'neutral'],
        'work' => ['label' => 'Work', 'accent' => 'gold'],
        'personal' => ['label' => 'Personal', 'accent' => 'coral'],
        'health' => ['label' => 'Health', 'accent' => 'sage'],
    ];

    public const PRIORITY_META = [
        'low' => ['label' => 'Low', 'accent' => 'neutral'],
        'medium' => ['label' => 'Medium', 'accent' => 'gold'],
        'high' => ['label' => 'High', 'accent' => 'coral'],
    ];

    protected $fillable = [
        'title',
        'notes',
        'category',
        'priority',
        'due_date',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'is_completed' => 'boolean',
        ];
    }

    public static function categories(): array
    {
        return array_keys(self::CATEGORY_META);
    }

    public static function priorities(): array
    {
        return array_keys(self::PRIORITY_META);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($term): void {
            $builder
                ->where('title', 'like', "%{$term}%")
                ->orWhere('notes', 'like', "%{$term}%");
        });
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return match ($status) {
            'active' => $query->where('is_completed', false),
            'done' => $query->where('is_completed', true),
            default => $query,
        };
    }

    public function scopeHighPriority(Builder $query, bool $enabled): Builder
    {
        if (! $enabled) {
            return $query;
        }

        return $query->where('priority', 'high');
    }
}
