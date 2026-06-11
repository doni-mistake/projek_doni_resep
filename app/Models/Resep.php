<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Resep extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'slug', 'author_id', 'kategori_id', 'deskripsi'];

    protected $with = ['author', 'kategori'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class); 
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? false, fn($query, $search) =>
            $query->where('judul', 'like', '%' . $search . '%')
        );

        $query->when($filters['kategori'] ?? false, fn($query, $kategori) =>
            $query->whereHas('kategori', fn($query) =>
            $query->where('slug', $kategori)));

        $query->when($filters['author'] ?? false, fn($query, $author) =>
            $query->whereHas('author', fn($query) =>
            $query->where('username', $author)));
    }
}
