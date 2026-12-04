<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    public const CATEGORIES = [
        'Computer Science',
        'Engineering',
        'Mathematics',
        'Khmer Literature',
        'English',
    ];

    protected $fillable = [
        'title', 'author', 'isbn', 'category', 'published_year',
        'copies_total', 'copies_available', 'shelf',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /** Search by title / author and filter by category. */
    public function scopeFilter($query, ?string $search, ?string $category)
    {
        if ($search !== null && trim($search) !== '') {
            $like = '%'.mb_strtolower(trim($search)).'%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(title) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(author) LIKE ?', [$like]);
            });
        }

        if ($category !== null && $category !== '') {
            $query->where('category', $category);
        }

        return $query;
    }
}
