@extends('layouts.app')
@section('content')
    <h1>Edit a Book</h1>
    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        <label>Title
            <input type="text" name="title" value="{{ old('title', $book->title) }}"
                @error('title') aria-invalid="true" @enderror>
        </label>
        @error('title')
            <small>{{ $message }}</small>
        @enderror
        <label>Author
            <input type="text" name="author" value="{{ old('author', $book->author) }}"
                @error('author') aria-invalid="true" @enderror>
        </label>
        @error('author')
            <small>{{ $message }}</small>
        @enderror

        <label>Year
            <input type="text" name="year" value="{{ old('year', $book->year) }}"
                @error('year') aria-invalid="true" @enderror>
        </label>
        @error('year')
            <small>{{ $message }}</small>
        @enderror

        <label>Category
            <select name="category_id">
                <option value="">-- Choose a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', isset($book) ? $book->category_id : null) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        @error('category_id')
            <small>{{ $message }}</small>
        @enderror


        <button type="submit">Update</button>
    </form>
@endsection
