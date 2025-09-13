<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = $request->input('title');
        $filter = $request->input('filter', '');

        // Start with a base query and filter by title first if provided
        $query = Book::query();
        
        if ($title) {
            $query->title($title);
        }
        
        // Apply additional filtering based on selected filter
        $query = match ($filter) {
            'popular_last_month' => $query->popularLastMonth(),
            'popular_last_6_months' => $query->popularLast6Months(),
            'highest_rating_last_month' => $query->highestRatingLastMonth(),
            'highest_rating_last_6_months' => $query->highestRatingLast6Months(),
            default => $query->latest()->withAverageRating()->withReviewsCount(),
        };

        // $books = $query->get();

        $cacheKey = 'books_' . md5($title . $filter . request()->page ?: 1);
        $books = cache()->remember($cacheKey, 3600, fn() => $query->paginate(10));

        return view('books.index', ['books' => $books]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $cacheKey = 'book_' . $id . '_reviews';

        $book = cache()->remember($cacheKey, 3600, fn() => Book::with(
            [
                'reviews' => fn($query) => $query->latest()->limit(10)
            ]
        )->withAverageRating()->withReviewsCount()->findOrFail($id));

        return view('books.show', [ 'book' => $book ] );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
