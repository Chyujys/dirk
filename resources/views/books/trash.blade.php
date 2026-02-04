@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Mono:wght@400;700&display=swap');
    
    .trash-container {
        font-family: 'DM Sans', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 3rem 1rem;
    }
    
    .trash-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        animation: slideUp 0.6s ease-out;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .trash-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        padding: 2.5rem 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .trash-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.4;
    }
    
    .trash-header-content {
        position: relative;
        z-index: 1;
    }
    
    .trash-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: white;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .trash-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .trash-subtitle {
        color: rgba(255, 255, 255, 0.95);
        margin-top: 0.75rem;
        font-size: 1.1rem;
        font-weight: 400;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .btn-modern {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .btn-restore {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }
    
    .btn-restore:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(17, 153, 142, 0.4);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        color: white;
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(235, 51, 73, 0.4);
    }
    
    .alert-box {
        padding: 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideIn 0.5s ease-out;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
        color: #004085;
        border-left: 4px solid #0066cc;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        color: #856404;
        border-left: 4px solid #ff9800;
    }
    
    .search-box {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 16px;
        margin: 2rem;
    }
    
    .search-input {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: 'DM Sans', sans-serif;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .btn-search {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .table-container {
        margin: 0 2rem 2rem 2rem;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .modern-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .modern-table th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: white;
    }
    
    .modern-table tbody tr {
        background: white;
        transition: all 0.3s ease;
    }
    
    .modern-table tbody tr:hover {
        background: #f8f9ff;
        transform: scale(1.01);
    }
    
    .modern-table td {
        padding: 1.5rem 1.5rem;
        border-bottom: 1px solid #f1f3f5;
    }
    
    .book-title {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    
    .book-info {
        color: #718096;
        font-size: 0.9rem;
    }
    
    .category-badge {
        display: inline-block;
        padding: 0.35rem 0.85rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    
    .date-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .date-primary {
        color: #2d3748;
        font-weight: 500;
        font-family: 'Space Mono', monospace;
    }
    
    .date-secondary {
        color: #a0aec0;
        font-size: 0.8rem;
    }
    
    .action-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 0 0.25rem;
    }
    
    .btn-restore-small {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }
    
    .btn-restore-small:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(17, 153, 142, 0.3);
    }
    
    .btn-delete-small {
        background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        color: white;
    }
    
    .btn-delete-small:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(235, 51, 73, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }
    
    .empty-icon {
        font-size: 4rem;
        color: #e2e8f0;
        margin-bottom: 1rem;
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 0.5; }
        50% { opacity: 1; }
    }
    
    .empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.5rem;
    }
    
    .empty-subtitle {
        color: #a0aec0;
    }
    
    .info-card {
        background: linear-gradient(135deg, #e0f2fe 0%, #ddd6fe 100%);
        margin: 2rem;
        padding: 2rem;
        border-radius: 16px;
        border-left: 4px solid #667eea;
    }
    
    .info-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .info-list li {
        padding: 0.75rem 0;
        color: #475569;
        display: flex;
        align-items: start;
        gap: 0.75rem;
        line-height: 1.6;
    }
    
    .info-icon {
        margin-top: 0.15rem;
    }
    
    .back-link {
        text-align: center;
        margin: 2rem;
        padding-bottom: 2rem;
    }
    
    .back-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .back-link a:hover {
        color: #764ba2;
        gap: 0.75rem;
    }
    
    .close-btn {
        background: none;
        border: none;
        color: inherit;
        font-size: 1.25rem;
        cursor: pointer;
        padding: 0.25rem 0.5rem;
        opacity: 0.7;
        transition: opacity 0.3s ease;
    }
    
    .close-btn:hover {
        opacity: 1;
    }
</style>

<div class="trash-container">
    <div class="trash-card" style="max-width: 1400px; margin: 0 auto;">
        <!-- Header -->
        <div class="trash-header">
            <div class="trash-header-content">
                <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1.5rem;">
                    <div>
                        <h1 class="trash-title">
                            <span class="trash-icon">
                                <i class="fas fa-trash-alt"></i>
                            </span>
                            Trash Bin
                        </h1>
                        <p class="trash-subtitle">Deleted books can be restored or permanently removed</p>
                    </div>
                    
                    @if($trashedBooks->total() > 0)
                    <div class="action-buttons">
                        <form action="{{ route('books.restore-all') }}" method="POST" onsubmit="return confirm('Restore all books from trash?')">
                            @csrf
                            <button type="submit" class="btn-modern btn-restore">
                                <i class="fas fa-undo"></i> Restore All
                            </button>
                        </form>
                        
                        <form action="{{ route('books.empty-trash') }}" method="POST" onsubmit="return confirm('⚠️ WARNING: This will permanently delete all books in trash. This action cannot be undone! Are you absolutely sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-modern btn-danger">
                                <i class="fas fa-fire"></i> Empty Trash
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Success/Info Messages -->
        @if(session('success'))
        <div style="padding: 0 2rem; padding-top: 2rem;">
            <div class="alert-box alert-success">
                <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                <span style="flex: 1;">{{ session('success') }}</span>
                <button class="close-btn" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        @if(session('info'))
        <div style="padding: 0 2rem; padding-top: 2rem;">
            <div class="alert-box alert-info">
                <i class="fas fa-info-circle" style="font-size: 1.5rem;"></i>
                <span style="flex: 1;">{{ session('info') }}</span>
                <button class="close-btn" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        <!-- Warning Banner -->
        @if($trashedBooks->total() > 0)
        <div style="padding: 0 2rem; padding-top: 2rem;">
            <div class="alert-box alert-warning">
                <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem;"></i>
                <span style="flex: 1;">Books in trash can be restored or permanently deleted. Permanent deletion cannot be undone.</span>
            </div>
        </div>
        @endif

        <!-- Search Form -->
        <div class="search-box">
            <form action="{{ route('books.trash') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 300px;">
                    <input type="text" 
                           name="search" 
                           value="{{ $search ?? '' }}"
                           placeholder="🔍 Search in trash (title, author, ISBN, category)..." 
                           class="search-input">
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Search
                </button>
                @if($search)
                <button type="button" onclick="window.location='{{ route('books.trash') }}'" class="btn-search" style="background: #6c757d;">
                    <i class="fas fa-times"></i> Clear
                </button>
                @endif
            </form>
        </div>

        <!-- Trashed Books Table -->
        <div class="table-container">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Deleted At</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trashedBooks as $book)
                    <tr>
                        <td>
                            <div class="book-title">{{ $book->title }}</div>
                        </td>
                        <td>
                            <div class="book-info">{{ $book->author }}</div>
                        </td>
                        <td>
                            <div class="book-info">{{ $book->isbn }}</div>
                        </td>
                        <td>
                            <span class="category-badge">{{ $book->category }}</span>
                        </td>
                        <td>
                            <div class="date-info">
                                <span class="date-primary">
                                    <i class="far fa-calendar"></i> {{ $book->deleted_at->format('M d, Y') }}
                                </span>
                                <span class="date-secondary">{{ $book->deleted_at->diffForHumans() }}</span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <form action="{{ route('books.restore', $book->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Restore this book?')">
                                @csrf
                                <button type="submit" class="action-btn btn-restore-small" title="Restore">
                                    <i class="fas fa-undo"></i> Restore
                                </button>
                            </form>
                            
                            <form action="{{ route('books.force-delete', $book->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('⚠️ WARNING: This will permanently delete this book. This action cannot be undone! Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete-small" title="Delete Permanently">
                                    <i class="fas fa-fire"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                                <div class="empty-title">
                                    @if($search)
                                        No books found matching "{{ $search }}"
                                    @else
                                        Trash is Empty
                                    @endif
                                </div>
                                <div class="empty-subtitle">
                                    @if($search)
                                        <a href="{{ route('books.trash') }}" style="color: #667eea; text-decoration: none; font-weight: 600;">View all trashed books</a>
                                    @else
                                        Deleted books will appear here
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($trashedBooks->hasPages())
        <div style="padding: 0 2rem 2rem 2rem;">
            {{ $trashedBooks->appends(['search' => $search])->links() }}
        </div>
        @endif

        <!-- Info Card -->
        <div class="info-card">
            <h3 class="info-title">
                <i class="fas fa-lightbulb"></i>
                How Trash Works
            </h3>
            <ul class="info-list">
                <li>
                    <i class="fas fa-check-circle text-green-600 info-icon"></i>
                    <span><strong>Restore:</strong> Returns the book to your active collection instantly</span>
                </li>
                <li>
                    <i class="fas fa-exclamation-triangle text-yellow-600 info-icon"></i>
                    <span><strong>Delete Forever:</strong> Permanently removes the book from database (cannot be undone)</span>
                </li>
                <li>
                    <i class="fas fa-undo text-green-600 info-icon"></i>
                    <span><strong>Restore All:</strong> Recovers all trashed books back to your library</span>
                </li>
                <li>
                    <i class="fas fa-fire text-red-600 info-icon"></i>
                    <span><strong>Empty Trash:</strong> Permanently deletes all books in trash (use with caution)</span>
                </li>
            </ul>
        </div>

        <!-- Back to Books Link -->
        <div class="back-link">
            <a href="{{ route('books.index') }}">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Books Collection</span>
            </a>
        </div>
    </div>
</div>
@endsection