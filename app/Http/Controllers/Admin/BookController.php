<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // fitur serach
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('author', 'like', '%'.$request->search.'%')
                    ->orWhere('isbn', 'like', '%'.$request->search.'%');
            });
        }

        // filter status
        if ($request->status == 'available') {
            $query->where('available', '>', 0);
        }

        if ($request->status == 'borrowed') {
            $query->where('available', '<=', 0);
        }

        // filter kategoru
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->latest()->paginate(10);

        $categories = Category::all();

        return view('admin.books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.books.form', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',

            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:0|max:'.date('Y'),

            'description' => 'nullable|string',

            'stock' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',

            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // handle upload ke public/covers
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('covers'), $filename);

            $validated['cover'] = 'covers/'.$filename;
        }

        $validated['available'] = $validated['stock'];

        Book::create($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {

        return view('admin.books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();

        return view('admin.books.form', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn,'.$book->id,
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',

            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:0|max:'.date('Y'),

            'description' => 'nullable|string',

            'stock' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',

            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // handle upload cover
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('covers'), $filename);

            $validated['cover'] = 'covers/'.$filename;
        }

        $validated['available'] = $validated['stock'];

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Data Buku berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        Book::where('id', $book->id)->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil Dihapus!');
    }
}
