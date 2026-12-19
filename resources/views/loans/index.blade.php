@extends('layouts.app')
@section('title', 'Borrowing History')
@section('content')
    <div class="library-heading">
        <h1>Borrowing History</h1>
        <a href="{{ route('books.index', ['availability' => 'available']) }}" role="button">Borrow a book</a>
    </div>
    <form method="GET" action="{{ route('loans.index') }}">
        <div class="library-filters">
            <label>Search book or borrower
                <input type="search" name="search" value="{{ $search }}" placeholder="Title, author or borrower">
            </label>
            <label>Status
                <select name="status">
                    <option value="all" @selected($status === 'all')>All loans</option>
                    <option value="active" @selected($status === 'active')>Active loans</option>
                    <option value="overdue" @selected($status === 'overdue')>Overdue</option>
                    <option value="returned" @selected($status === 'returned')>Returned</option>
                </select>
            </label>
        </div>
        <div class="library-actions">
            <button type="submit">Search / Filter</button>
            <a href="{{ route('loans.index') }}" role="button" class="outline secondary">Clear</a>
        </div>
    </form>
    <div class="overflow-auto">
        <table>
            <thead>
                <tr><th>Book</th><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th>Processed by</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>
                            @if ($loan->book_id)
                                <a href="{{ route('books.show', $loan->book_id) }}">{{ $loan->book_title }}</a>
                            @else
                                {{ $loan->book_title }} <small>(deleted book)</small>
                            @endif
                            <small class="library-subtext">{{ $loan->book_author }}</small>
                        </td>
                        <td>{{ $loan->borrower_name }}</td>
                        <td>{{ $loan->borrowed_at->format('M j, Y') }}</td>
                        <td>{{ $loan->due_date->format('M j, Y') }}</td>
                        <td>{{ $loan->returned_at?->format('M j, Y') ?? '—' }}</td>
                        <td><x-loan-status :status="$loan->status()" /></td>
                        <td>
                            <small class="library-subtext">Issued: {{ $loan->issuedBy?->name ?? '—' }}</small>
                            @if ($loan->returned_at)
                                <small class="library-subtext">Received: {{ $loan->receivedBy?->name ?? '—' }}</small>
                            @endif
                        </td>
                        <td>
                            @if (!$loan->returned_at)
                                <form method="POST" action="{{ route('loans.return', $loan) }}" onsubmit="return confirm('Mark this book as returned?');">
                                    @csrf
                                    @method('PATCH')
                                    <button class="compact-button" type="submit">Return</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">No borrowing records match your search.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-library-pagination :items="$loans" />
@endsection
