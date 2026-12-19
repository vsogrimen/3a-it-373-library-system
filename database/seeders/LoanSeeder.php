<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        // Optional sample loan for a disposable demonstration database.
        $book = Book::whereDoesntHave('activeLoan')->first();

        if ($book !== null) {
            Loan::factory()->for($book)->create(['borrower_name' => 'Demo Borrower']);
        }
    }
}
