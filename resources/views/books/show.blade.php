@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <p><a href="{{ route('books.index') }}">← Back to Books</a></p>
    <h1>{{ $book->title }}</h1>
    <div class="library-book-detail">
        @if ($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="120">
        @endif
        <div>
            <p>By {{ $book->author }}{{ $book->year ? ', ' . $book->year : '' }}</p>
            <p>Category: {{ $book->category?->name ?? 'Uncategorized' }}</p>
            <p>Status: <x-loan-status :status="$book->activeLoan?->status() ?? 'Available'" /></p>
            <a href="{{ route('books.edit', $book) }}">Edit this book</a>
        </div>
    </div>

    <article>
        @if ($book->activeLoan)
            <h2>Current loan</h2>
            <p>Borrower: {{ $book->activeLoan->borrower_name }}</p>
            <p>Borrowed: {{ $book->activeLoan->borrowed_at->format('M j, Y') }}</p>
            <p>Due: {{ $book->activeLoan->due_date->format('M j, Y') }}</p>
            <form method="POST" action="{{ route('loans.return', $book->activeLoan) }}" onsubmit="return confirm('Mark this book as returned?');">
                @csrf
                @method('PATCH')
                <button type="submit">Return book</button>
            </form>
        @else
            <h2>Borrow this book</h2>
            <form method="POST" action="{{ route('loans.store', $book) }}">
                @csrf
                <label>Borrower name
                    <input type="text" name="borrower_name" required maxlength="255" value="{{ old('borrower_name') }}">
                </label>
                <label>Due date
                    <input type="date" name="due_date" required min="{{ today()->toDateString() }}"
                        value="{{ old('due_date', today()->addWeek()->toDateString()) }}">
                </label>
                <button type="submit">Confirm borrowing</button>
            </form>
        @endif
    </article>
@endsection
