@extends('layouts.app')

@section('title', 'Books List - Library System')

@section('content')
<style>
    /* Search bar enhancement */
    .search-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .search-input-group {
        position: relative;
        max-width: 800px;
        margin: 0 auto;
    }

    .search-input-group input {
        border-radius: 50px;
        border: none;
        padding: 15px 25px;
        font-size: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }

    .search-input-group input:focus {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }

    .search-input-group .btn {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
    }

    .search-input-group .btn-primary {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .search-input-group .btn-secondary {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    /* Filter Section */
    .filter-container {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    }

    .filter-container .form-select {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        padding: 10px 15px;
        transition: all 0.3s;
    }

    .filter-container .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .filter-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 50px;
        background: #e7f3ff;
        color: #0066cc;
        font-weight: 600;
        margin: 5px;
        font-size: 0.85rem;
    }

    .books-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .books-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px 30px;
    }

    .table-enhanced thead th {
        background: #f1f3f5;
        font-weight: 700;
        border: none;
    }

    .badge-enhanced {
        padding: 8px 16px;
        border-radius: 50px;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        font-weight: 600;
    }

    /* Book Image Styles */
    .book-image {
        width: 60px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }

    .book-image:hover {
        transform: scale(1.1);
        cursor: pointer;
    }

    .no-image-placeholder {
        width: 60px;
        height: 80px;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .isbn-code {
        font-family: monospace;
        background: #f8f9fa;
        padding: 5px 12px;
        border-radius: 8px;
    }

    .row-number {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50%;
        font-weight: 700;
    }

    /* Action buttons */
    .action-btns .btn {
        border-radius: 12px;
        padding: 6px 12px;
        font-size: 0.85rem;
        margin: 2px;
    }

    /* Export Buttons */
    .export-btn {
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        color: white;
    }

    .btn-pdf {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .btn-pdf:hover {
        background: linear-gradient(135deg, #e082ea 0%, #e4465b 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(240, 147, 251, 0.4);
    }

    /* Pagination */
    .pagination {
        justify-content: center;
        margin: 0;
    }

    .pagination .page-link {
        min-width: 40px;
        text-align: center;
        border-radius: 10px;
        margin: 0 4px;
        border: none;
        color: #667eea;
        font-weight: 600;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    /* Print Styles */
    @media print {
        .search-container,
        .filter-container,
        .action-btns,
        .pagination,
        .btn,
        .no-print {
            display: none !important;
        }

        .books-card {
            box-shadow: none;
        }

        .table {
            font-size: 12px;
        }

        .row-number {
            background: #667eea !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .badge-enhanced {
            background: #43e97b !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<!-- Search Section -->
<div class="search-container">
    <form action="{{ route('books.index') }}" method="GET" id="searchForm">
        <div class="search-input-group input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="🔍 Search by title, author, ISBN, or category...">
            <button class="btn btn-primary" type="submit">Search</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- Filter Section -->
<div class="filter-container">
    <form action="{{ route('books.index') }}" method="GET" id="filterForm">
        <input type="hidden" name="search" value="{{ request('search') }}">
        
        <div class="row align-items-end">
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">📂 Category</label>
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">📅 Year</label>
                <select name="year" class="form-select" onchange="this.form.submit()">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">📦 Availability</label>
                <select name="availability" class="form-select" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="in_stock" {{ request('availability') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                    <option value="out_of_stock" {{ request('availability') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">🔢 Sort By</label>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">Default</option>
                    <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title (A-Z)</option>
                    <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title (Z-A)</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price (Low-High)</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price (High-Low)</option>
                    <option value="year_desc" {{ request('sort') == 'year_desc' ? 'selected' : '' }}>Year (Newest)</option>
                    <option value="year_asc" {{ request('sort') == 'year_asc' ? 'selected' : '' }}>Year (Oldest)</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <a href="{{ route('books.index') }}" class="btn btn-secondary w-100">🔄 Clear Filters</a>
            </div>
        </div>

        <!-- Active Filters Display -->
        @if(request()->hasAny(['category', 'year', 'availability', 'sort']))
        <div class="mt-3">
            <strong>Active Filters:</strong>
            @if(request('category'))
                <span class="filter-badge">Category: {{ request('category') }}</span>
            @endif
            @if(request('year'))
                <span class="filter-badge">Year: {{ request('year') }}</span>
            @endif
            @if(request('availability'))
                <span class="filter-badge">
                    {{ request('availability') == 'in_stock' ? 'In Stock' : 'Out of Stock' }}
                </span>
            @endif
            @if(request('sort'))
                <span class="filter-badge">Sorted</span>
            @endif
        </div>
        @endif
    </form>
</div>

<!-- Books List -->
<div class="card books-card">
    <div class="card-header books-card-header d-flex justify-content-between align-items-center flex-wrap">
        <h4 class="mb-0">📚 Books Collection</h4>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            <a href="{{ route('books.create') }}" class="btn btn-light">➕ Add New Book</a>
            <button onclick="window.print()" class="btn export-btn btn-pdf no-print">
                📄 Print PDF
            </button>
            <a href="{{ route('books.export.pdf', request()->all()) }}" class="btn export-btn btn-pdf no-print">
                💾 Download PDF
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        @if($books->count())
        <div class="table-responsive">
            <table class="table table-enhanced align-middle mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Year</th>
                    <th class="no-print">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($books as $book)
                <tr>
                    <td><span class="row-number">{{ $books->firstItem() + $loop->index }}</span></td>
                    <td>
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="book-image">
                        @else
                            <div class="no-image-placeholder">📚</div>
                        @endif
                    </td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td><code class="isbn-code">{{ $book->isbn }}</code></td>
                    <td><span class="badge-enhanced">{{ $book->category }}</span></td>
                    <td>{{ $book->quantity }}</td>
                    <td>₱{{ number_format($book->price, 2) }}</td>
                    <td>{{ $book->publication_year }}</td>
                    <td class="no-print">
                        <div class="action-btns d-flex flex-wrap">
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-info">👁 View</a>
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">✏ Edit</a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">🗑 Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 no-print">
            <div class="row align-items-center">
                <div class="col-md-6 text-muted mb-2 mb-md-0">
                    Showing <strong>{{ $books->firstItem() }}</strong>
                    to <strong>{{ $books->lastItem() }}</strong>
                    of <strong>{{ $books->total() }}</strong> results
                </div>
                <div class="col-md-6 d-flex justify-content-md-end justify-content-center">
                    {{ $books->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

        @else
            <div class="text-center p-5">
                <div class="mb-3">
                    <svg width="100" height="100" fill="#dee2e6" viewBox="0 0 16 16">
                        <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                    </svg>
                </div>
                <h5 class="text-muted">No books found</h5>
                <p class="text-muted">Try adjusting your search or filter criteria</p>
            </div>
        @endif
    </div>
</div>
@endsection