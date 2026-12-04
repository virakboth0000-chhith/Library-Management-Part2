<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::filter($request->query('q'), $request->query('category'))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Book::CATEGORIES,
            'total' => Book::count(),
        ]);
    }

    public function create()
    {
        return view('books.create', [
            'book' => new Book(['copies_total' => 1]),
            'categories' => Book::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['copies_available'] = $data['copies_total'];

        $book = Book::create($data);

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" created");
    }

    public function show(Book $book)
    {
        $book->load(['borrowings.member']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Book::CATEGORIES,
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $this->validated($request, $book);

        // Keep "available" in step when the total number of copies changes.
        $delta = $data['copies_total'] - $book->copies_total;
        $data['copies_available'] = max(0, $book->copies_available + $delta);

        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    public function destroy(Book $book): RedirectResponse
    {
        $title = $book->title;
        $book->delete(); // borrowings are removed by the cascading foreign key

        return redirect()->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $max = (int) date('Y');

        return $request->validate([
            'isbn' => ['required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category' => ['nullable', Rule::in(Book::CATEGORIES)],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'published_year' => ['nullable', 'integer', 'min:1900', "max:{$max}"],
            'copies_total' => ['required', 'integer', 'min:0', 'max:1000'],
            'shelf' => ['nullable', 'string', 'max:20'],
        ], [
            'published_year.integer' => "Must be 1900 to {$max}.",
            'published_year.min' => "Must be 1900 to {$max}.",
            'published_year.max' => "Must be 1900 to {$max}.",
        ], [
            'published_year' => 'year',
            'copies_total' => 'copies',
        ]);
    }
}
