@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="library-heading">
        <h1>Dashboard</h1>
        <a href="{{ route('books.index') }}" role="button">Browse books</a>
    </div>
    <div class="library-stats">
        <article>
            <small>Total books</small>
            <strong>{{ $totalBooks }}</strong>
            <a href="{{ route('books.index') }}">All books</a>
        </article>
        <article>
            <small>Available</small>
            <strong>{{ $availableBooks }}</strong>
            <a href="{{ route('books.index', ['availability' => 'available']) }}">Available books</a>
        </article>
        <article>
            <small>Borrowed</small>
            <strong>{{ $borrowedBooks }}</strong>
            <a href="{{ route('loans.index', ['status' => 'active']) }}">Active loans</a>
        </article>
        <article>
            <small>Overdue (of borrowed)</small>
            <strong class="overdue-number">{{ $overdueBooks }}</strong>
            <a href="{{ route('loans.index', ['status' => 'overdue']) }}">Overdue loans</a>
        </article>
    </div>
    <section>
        <div class="library-heading">
            <h2>Recent borrowing activity</h2>
            <a href="{{ route('loans.index') }}">View all history</a>
        </div>
        <div class="overflow-auto">
            <table>
                <thead><tr><th>Book</th><th>Borrower</th><th>Due date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentLoans as $loan)
                        <tr>
                            <td>{{ $loan->book_title }}</td>
                            <td>{{ $loan->borrower_name }}</td>
                            <td>{{ $loan->due_date->format('M j, Y') }}</td>
                            <td><x-loan-status :status="$loan->status()" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No borrowing activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
