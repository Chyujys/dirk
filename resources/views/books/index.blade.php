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
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);
    }

    .search-input-group .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 87, 108, 0.4);
    }

    .search-input-group .btn-secondary {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }

    .search-input-group .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 172, 254, 0.4);
    }

    /* Enhanced card */
    .books-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .books-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px 30px;
        border-bottom: none;
    }

    .books-card-header h4 {
        font-weight: 700;
        margin: 0;
        font-size: 1.5rem;
    }

    .books-card-header .btn {
        background: white;
        color: #667eea;
        border: none;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(255,255,255,0.3);
    }

    .books-card-header .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255,255,255,0.4);
    }

    /* Enhanced table */
    .table-enhanced {
        margin: 0;
    }

    .table-enhanced thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        color: #495057;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
        padding: 18px 15px;
    }

    .table-enhanced tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f3f5;
    }

    .table-enhanced tbody tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #fff5f8 100%);
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .table-enhanced tbody td {
        vertical-align: middle;
        padding: 18px 15px;
        border: none;
    }

    /* Badge enhancement */
    .badge-enhanced {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        border: none;
        box-shadow: 0 3px 10px rgba(67, 233, 123, 0.3);
    }

    /* ISBN code styling */
    .isbn-code {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 5px 12px;
        border-radius: 8px;
        font-family: 'Courier New', monospace;
        font-weight: 600;
        font-size: 0.9rem;
        border: 1px solid #dee2e6;
    }

    /* Title styling */
    .book-title {
        color: #2d3748;
        font-weight: 700;
        font-size: 1.05rem;
    }

    /* Action buttons */
    .action-btn {
        border-radius: 10px;
        padding: 8px 12px;
        transition: all 0.3s;
        border: none;
        font-weight: 600;
        margin: 0 2px;
    }

    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .action-btn-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .action-btn-warning {
        background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
        color: white;
    }

    .action-btn-danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    /* Empty state */
    .empty-state {
        padding: 80px 20px;
        text-align: center;
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: white;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .empty-state h3 {
        color: #2d3748;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 30px;
    }

    .empty-state .btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s;
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .empty-state .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }

    /* Quantity badge */
    .quantity-badge {
        display: inline-block;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(67, 233, 123, 0.3);
    }

    /* Price styling */
    .price-tag {
        color: #f5576c;
        font-weight: 700;
        font-size: 1.05rem;
    }

    /* Year badge */
    .year-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 15px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Pagination enhancement */
    .pagination {
        margin-top: 30px;
    }

    .pagination .page-link {
        border-radius: 10px;
        margin: 0 5px;
        border: none;
        color: #667eea;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .pagination .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    /* Row number styling */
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
        font-size: 0.9rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .search-container {
            padding: 20px;
        }
        
        .books-card-header h4 {
            font-size: 1.2rem;
        }
        
        .action-btn {
            padding: 6px 10px;
            font-size: 0.9rem;
        }
    }
</style>

<!-- Search Section -->
<div class="search-container">
    <form action="{{ route('books.index') }}" method="GET">
        <div class="search-input-group input-group">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="🔍 Search by title, author, ISBN, or category...">
            
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i> Search
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Books List Card -->
<div class="card books-card">
    <div class="card-header books-card-header d-flex justify-content-between align-items-center">
        <h4>
            <i class="bi bi-book-half"></i> Books Collection
        </h4>
        <a href="{{ route('books.create') }}" class="btn">
            <i class="bi bi-plus-circle"></i> Add New Book
        </a>
    </div>
    <div class="card-body p-0">
        @if($books->count() > 0)
            <div class="table-responsive">
                <table class="table table-enhanced">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Category</th>
                            <th width="100">Quantity</th>
                            <th width="120">Price</th>
                            <th width="100">Year</th>
                            <th width="200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                        <tr>
                            <td>
                                <span class="row-number">
                                    {{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}
                                </span>
                            </td>
                            <td>
                                <span class="book-title">{{ $book->title }}</span>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>
                                <code class="isbn-code">{{ $book->isbn }}</code>
                            </td>
                            <td>
                                <span class="badge badge-enhanced">{{ $book->category }}</span>
                            </td>
                            <td>
                                <span class="quantity-badge">{{ $book->quantity }}</span>
                            </td>
                            <td>
                                <span class="price-tag">₱{{ number_format($book->price, 2) }}</span>
                            </td>
                            <td>
                                <span class="year-badge">{{ $book->publication_year }}</span>
                            </td>
                            <td>
                                <a href="{{ route('books.show', $book) }}" 
                                   class="btn btn-sm action-btn action-btn-info"
                                   title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('books.edit', $book) }}" 
                                   class="btn btn-sm action-btn action-btn-warning"
                                   title="Edit Book">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('books.destroy', $book) }}" 
                                      method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('⚠️ Are you sure you want to delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm action-btn action-btn-danger"
                                            title="Delete Book">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 pb-4">
                {{ $books->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <h3>No Books Found</h3>
                <p>Your library collection is empty. Start by adding your first book!</p>
                <a href="{{ route('books.create') }}" class="btn">
                    <i class="bi bi-plus-circle"></i> Add Your First Book
                </a>
            </div>
        @endif
    </div>
</div>
@endsection