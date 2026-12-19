<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'active_book_id', 'book_title', 'book_author',
        'borrower_name', 'borrowed_by', 'returned_by',
        'borrowed_at', 'due_date', 'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_date' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrowed_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('returned_at');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->active()->where('due_date', '<', today()->toDateString());
    }

    public function isOverdue(): bool
    {
        return $this->returned_at === null && $this->due_date->lt(today());
    }

    public function status(): string
    {
        if ($this->returned_at !== null) {
            return 'Returned';
        }

        return $this->isOverdue() ? 'Overdue' : 'Borrowed';
    }
}
