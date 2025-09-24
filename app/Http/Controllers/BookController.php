<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookCreateRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::paginate(5);
        return view('books.index', ['books' => $books]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookCreateRequest $request)
    {
        # Validated with the BookCreateRequest
        $validated = $request->validated();

        $book = new Book($validated);
        $book->save();

        return redirect()->route('books.index')->with('message', 'Book successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return view('books.show', ['book' => $book]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        return view('books.edit', ['book' => $book]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BookCreateRequest $request, string $id)
    {
        $book = Book::findOrFail($id);
        $validated = $request->validated();

        $book->update($validated);

        return redirect()->route('books.index')->with('message', 'Book successfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('message', 'Book successfully deleted!');
    }

    /**
     * Display a listing of books with quantity <= 0.
     */
    public function order()
    {
        $books = Book::where('quantity', '<=', 0)->paginate(5);
        return view('books.order', ['books' => $books]);
    }
}
