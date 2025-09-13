@extends('layouts.app')

@section('content')
    <h1 class="text-2xl mb-10">Add Review for {{ $book->title }}</h1>
    
    @if ($errors->any())
        <div class="error-container mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('books.reviews.store', $book) }}">
        @csrf
        <label for="review">Review</label>
        <textarea name="review" id="review" class="input mb-1 @error('review') error-input @enderror" required>{{ old('review') }}</textarea>
        @error('review')
            <div class="error-message mb-4">{{ $message }}</div>
        @enderror

        <label for="rating">Rating</label>
        <select name="rating" id="rating" class="input mb-1 @error('rating') error-input @enderror" required>
            <option value="">Select a rating</option>
            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
        @error('rating')
            <div class="error-message mb-4">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Add Review</button>
    </form>
@endsection