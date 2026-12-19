<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Loan> */
class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'active_book_id' => fn (array $attributes) => $attributes['book_id'],
            'book_title' => fn (array $attributes) => Book::findOrFail($attributes['book_id'])->title,
            'book_author' => fn (array $attributes) => Book::findOrFail($attributes['book_id'])->author,
            'borrower_name' => fake()->name(),
            'borrowed_at' => now(),
            'due_date' => today()->addWeek()->toDateString(),
        ];
    }

    public function returned(): static
    {
        return $this->state(fn () => [
            'active_book_id' => null,
            'returned_at' => now(),
        ]);
    }
}
