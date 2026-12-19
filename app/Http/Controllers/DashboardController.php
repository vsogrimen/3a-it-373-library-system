<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBooks = Book::count();
        $availableBooks = Book::whereDoesntHave('activeLoan')->count();
        $borrowedBooks = Book::whereHas('activeLoan')->count();
        $overdueBooks = Loan::overdue()->count();
        $recentLoans = Loan::latest('borrowed_at')->orderByDesc('id')->limit(5)->get();

        return view('dashboard', compact(
            'totalBooks', 'availableBooks', 'borrowedBooks', 'overdueBooks', 'recentLoans'
        ));
    }
}
