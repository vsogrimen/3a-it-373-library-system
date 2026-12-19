<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => 'nullable|in:all,active,overdue,returned',
            'search' => 'nullable|string|max:255',
        ]);

        $status = $filters['status'] ?? 'all';
        $search = $filters['search'] ?? '';

        $loans = Loan::with(['issuedBy', 'receivedBy'])
            ->when($status === 'active', fn ($query) => $query->active())
            ->when($status === 'overdue', fn ($query) => $query->overdue())
            ->when($status === 'returned', fn ($query) => $query->whereNotNull('returned_at'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('book_title', 'like', "%{$search}%")
                        ->orWhere('book_author', 'like', "%{$search}%")
                        ->orWhere('borrower_name', 'like', "%{$search}%");
                });
            })
            ->latest('borrowed_at')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('loans.index', compact('loans', 'status', 'search'));
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'due_date' => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);

        try {
            DB::transaction(function () use ($book, $data, $request) {
                $currentBook = Book::query()->lockForUpdate()->findOrFail($book->id);

                if ($currentBook->activeLoan()->exists()) {
                    throw ValidationException::withMessages([
                        'borrower_name' => 'This book is already borrowed.',
                    ]);
                }

                Loan::create([
                    'book_id' => $currentBook->id,
                    'active_book_id' => $currentBook->id,
                    'book_title' => $currentBook->title,
                    'book_author' => $currentBook->author,
                    'borrower_name' => $data['borrower_name'],
                    'borrowed_by' => $request->user()->id,
                    'borrowed_at' => now(),
                    'due_date' => $data['due_date'],
                ]);
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'borrower_name' => 'This book is already borrowed.',
            ]);
        }

        return redirect()->route('books.show', $book)
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Request $request, Loan $loan): RedirectResponse
    {
        DB::transaction(function () use ($request, $loan) {
            $currentLoan = Loan::query()->lockForUpdate()->findOrFail($loan->id);

            if ($currentLoan->returned_at !== null) {
                throw ValidationException::withMessages([
                    'loan' => 'This loan has already been returned.',
                ]);
            }

            $currentLoan->update([
                'returned_at' => now(),
                'returned_by' => $request->user()->id,
                'active_book_id' => null,
            ]);
        }, 3);

        return redirect()->route('loans.index')
            ->with('success', 'Book returned successfully. It is now available.');
    }
}
