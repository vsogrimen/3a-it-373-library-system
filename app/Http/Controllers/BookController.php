<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'availability' => 'nullable|in:available,borrowed,overdue',
        ]);

        $search = $filters['search'] ?? '';
        $categoryId = $filters['category_id'] ?? null;
        $availability = $filters['availability'] ?? '';

        $books = Book::with(['category', 'activeLoan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== null, fn ($query) => $query->where('category_id', $categoryId))
            ->when($availability === 'available', fn ($query) => $query->whereDoesntHave('activeLoan'))
            ->when($availability === 'borrowed', fn ($query) => $query->whereHas('activeLoan'))
            ->when($availability === 'overdue', fn ($query) => $query->whereHas('activeLoan', fn ($loan) => $loan->overdue()))
            ->orderBy('title')->orderBy('id')
            ->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories', 'search', 'categoryId', 'availability'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'activeLoan']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        DB::transaction(function () use ($book) {
            $currentBook = Book::query()->lockForUpdate()->findOrFail($book->id);

            if ($currentBook->activeLoan()->exists()) {
                throw ValidationException::withMessages([
                    'book' => 'Return this book before deleting it.',
                ]);
            }

            $currentBook->delete();
        }, 3);

        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
