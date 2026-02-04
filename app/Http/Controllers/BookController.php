<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Book::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Year filter
        if ($request->filled('year')) {
            $query->where('publication_year', $request->year);
        }

        // Availability filter
        if ($request->filled('availability')) {
            if ($request->availability == 'in_stock') {
                $query->where('quantity', '>', 0);
            } elseif ($request->availability == 'out_of_stock') {
                $query->where('quantity', '=', 0);
            }
        }

        // Sorting
        switch ($request->sort) {
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'year_desc':
                $query->orderBy('publication_year', 'desc');
                break;
            case 'year_asc':
                $query->orderBy('publication_year', 'asc');
                break;
            default:
                $query->latest();
        }

        // Get all unique categories for filter dropdown
        $categories = Book::distinct()->pluck('category')->filter()->sort()->values();
        
        // Get all unique years for filter dropdown
        $years = Book::distinct()
            ->pluck('publication_year')
            ->filter()
            ->sort()
            ->reverse()
            ->values();

        $books = $query->paginate(10)->withQueryString();

        return view('books.index', compact('books', 'categories', 'years'));
    }

    /**
     * Export books to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Book::query();

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('year')) {
            $query->where('publication_year', $request->year);
        }

        if ($request->filled('availability')) {
            if ($request->availability == 'in_stock') {
                $query->where('quantity', '>', 0);
            } elseif ($request->availability == 'out_of_stock') {
                $query->where('quantity', '=', 0);
            }
        }

        // Apply sorting
        switch ($request->sort) {
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'year_desc':
                $query->orderBy('publication_year', 'desc');
                break;
            case 'year_asc':
                $query->orderBy('publication_year', 'asc');
                break;
            default:
                $query->latest();
        }

        $books = $query->get();
        $filters = $request->only(['search', 'category', 'year', 'availability', 'sort']);

        $pdf = Pdf::loadView('books.pdf', compact('books', 'filters'));
        
        return $pdf->download('books-list-' . date('Y-m-d-His') . '.pdf');
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn|max:20',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image == '1') {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $validated['image'] = null;
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    /**
     * Soft delete the book (move to trash)
     */
    public function destroy(Book $book)
    {
        $book->delete(); // Soft delete

        return redirect()->route('books.index')
            ->with('success', 'Book moved to trash successfully!');
    }

    /**
     * Display a listing of trashed books
     */
    public function trash(Request $request)
    {
        $search = $request->input('search');

        $trashedBooks = Book::onlyTrashed()
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                             ->orWhere('author', 'like', "%{$search}%")
                             ->orWhere('isbn', 'like', "%{$search}%")
                             ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest('deleted_at')
            ->paginate(10);

        return view('books.trash', compact('trashedBooks', 'search'));
    }

    /**
     * Restore a single trashed book
     */
    public function restore($id)
    {
        $book = Book::onlyTrashed()->findOrFail($id);
        $book->restore();

        return redirect()->route('books.trash')
            ->with('success', 'Book restored successfully!');
    }

    /**
     * Permanently delete a single trashed book
     */
    public function forceDelete($id)
    {
        $book = Book::onlyTrashed()->findOrFail($id);
        
        // Store book title for success message
        $bookTitle = $book->title;
        
        // Delete image file if exists
        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }
        
        $book->forceDelete(); // Permanent deletion

        return redirect()->route('books.trash')
            ->with('success', "Book '{$bookTitle}' permanently deleted!");
    }

    /**
     * Restore all trashed books
     */
    public function restoreAll()
    {
        $count = Book::onlyTrashed()->count();
        
        if ($count === 0) {
            return redirect()->route('books.trash')
                ->with('info', 'Trash is already empty!');
        }

        Book::onlyTrashed()->restore();

        return redirect()->route('books.trash')
            ->with('success', "All {$count} book(s) restored successfully!");
    }

    /**
     * Permanently delete all trashed books (empty trash)
     */
    public function emptyTrash()
    {
        $count = Book::onlyTrashed()->count();
        
        if ($count === 0) {
            return redirect()->route('books.trash')
                ->with('info', 'Trash is already empty!');
        }

        // Delete all images from trashed books
        $trashedBooks = Book::onlyTrashed()->get();
        foreach ($trashedBooks as $book) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
        }

        Book::onlyTrashed()->forceDelete();

        return redirect()->route('books.trash')
            ->with('success', "Trash emptied! {$count} book(s) permanently deleted.");
    }
    
}