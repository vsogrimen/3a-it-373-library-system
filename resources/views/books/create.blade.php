@extends('layouts.app')
@section('content')
    <h1>Add a Book</h1>
    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        <label>Title
            <input type="text" name="title" value="{{ old('title') }}" @error('title') aria-invalid="true" @enderror>
        </label>
        @error('title')
            <small>{{ $message }}</small>
        @enderror
        <label>Author
            <input type="text" name="author" value="{{ old('author') }}" @error('author') aria-invalid="true" @enderror>
        </label>
        @error('author')
            <small>{{ $message }}</small>
        @enderror

        <label>Year
            <input type="text" name="year" value="{{ old('year') }}" @error('year') aria-invalid="true" @enderror>
        </label>
        @error('year')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Save</button>
    </form>
@endsection
