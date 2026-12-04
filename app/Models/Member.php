<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'address', 'joined_at'];

    protected function casts(): array
    {
        return ['joined_at' => 'date'];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /** MEM-0001 style code, derived from the id. */
    protected function code(): Attribute
    {
        return Attribute::get(fn () => sprintf('MEM-%04d', $this->id));
    }

    /** Search by name or member code (MEM-0003, mem-3 ...). */
    public function scopeSearch($query, ?string $search)
    {
        $search = trim((string) $search);
        if ($search === '') {
            return $query;
        }

        $like = '%'.mb_strtolower($search).'%';

        return $query->where(function ($q) use ($search, $like) {
            $q->whereRaw('LOWER(name) LIKE ?', [$like]);
            if (preg_match('/^(?:mem-?)?(\d+)$/i', $search, $m)) {
                $q->orWhere('id', (int) $m[1]);
            }
        });
    }
}
