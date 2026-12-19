@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <div class="library-heading">
        <h1>Books</h1>
        <a href="{{ route('books.create') }}" role="button">Add Book</a>
    </div>
    <form method="GET" action="{{ route('books.index') }}">
        <div class="library-filters">
            <label>Search title or author
                <input type="search" name="search" value="{{ $search }}" placeholder="Search title or author">
            </label>
            <label>Category
                <select name="category_id">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Availability
                <select name="availability">
                    <option value="">Any status</option>
                    <option value="available" @selected($availability === 'available')>Available</option>
                    <option value="borrowed" @selected($availability === 'borrowed')>Borrowed (including overdue)</option>
                    <option value="overdue" @selected($availability === 'overdue')>Overdue</option>
                </select>
            </label>
        </div>
        <div class="library-actions">
            <button type="submit">Search / Filter</button>
            <a href="{{ route('books.index') }}" role="button" class="outline secondary">Clear</a>
        </div>
    </form>

    <div class="overflow-auto">
        <table>
            <thead>
                <tr>
                    <th>Cover</th><th>Title</th><th>Author</th><th>Year</th><th>Category</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            @if ($book->cover)
                                <img class="library-cover" src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="60">
                            @else
                                <span class="cover-placeholder">No cover</span>
                            @endif
                        </td>
                        <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->year ?? '—' }}</td>
                        <td>{{ $book->category?->name ?? 'Uncategorized' }}</td>
                        <td><x-loan-status :status="$book->activeLoan?->status() ?? 'Available'" /></td>
                        <td>
                            <div class="library-actions">
                                <a href="{{ route('books.show', $book) }}">{{ $book->activeLoan ? 'View loan' : 'Borrow' }}</a>
                                <a href="{{ route('books.edit', $book) }}">Edit</a>
                                @if (auth()->user()->isAdmin())
                                    @if ($book->activeLoan)
                                        <small>Return before deleting</small>
                                    @else
                                        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="outline secondary compact-button">Delete</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No books match your search.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-library-pagination :items="$books" />
@endsection
