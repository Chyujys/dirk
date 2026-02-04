@extends('layouts.app')
@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --blue-gradient: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
        --blue-dark-gradient: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        --blue-light-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --cyan-gradient: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --info-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    /* Welcome Section Styles */
    .welcome-hero {
        background: var(--blue-gradient);
        border-radius: 20px;
        padding: 60px 40px;
        margin-bottom: 40px;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(33, 147, 176, 0.3);
    }

    .welcome-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1) rotate(0deg); }
        50% { transform: scale(1.1) rotate(180deg); }
    }

    .welcome-hero-content {
        position: relative;
        z-index: 1;
    }

    .welcome-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .welcome-subtitle {
        font-size: 1.3rem;
        opacity: 0.95;
        margin-bottom: 30px;
    }

    .welcome-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .welcome-feature {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 25px;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .welcome-feature:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .welcome-feature-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
    }

    .welcome-feature-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .welcome-feature-desc {
        font-size: 0.95rem;
        opacity: 0.9;
    }

    .dash-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 20px;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
        border: none;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(33, 147, 176, 0.15);
    }
    
    .dash-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(79, 172, 254, 0.2), transparent);
        transition: left 0.5s;
    }
    
    .dash-card:hover::before {
        left: 100%;
    }
    
    .dash-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(33, 147, 176, 0.25);
    }

    .icon-container {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .icon-container.primary {
        background: var(--blue-gradient);
        box-shadow: 0 10px 25px rgba(33, 147, 176, 0.4);
    }

    .icon-container.success {
        background: var(--cyan-gradient);
        box-shadow: 0 10px 25px rgba(102, 166, 255, 0.4);
    }

    .icon-container.warning {
        background: var(--blue-light-gradient);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    .dashboard-title {
        font-weight: 800;
        letter-spacing: -0.5px;
        background: var(--blue-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
        display: inline-block;
    }

    .dashboard-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--blue-gradient);
        border-radius: 2px;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        background: var(--blue-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: countUp 1s ease-out;
    }

    @keyframes countUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        margin: 5px;
    }

    .status-badge.success {
        background: var(--success-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(17, 153, 142, 0.3);
    }

    .status-badge.danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
    }

    .custom-divider {
        height: 3px;
        background: linear-gradient(90deg, transparent, #2193b0, transparent);
        border: none;
        margin: 3rem 0;
    }

    .card-label {
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-right: 15px;
        margin-bottom: 15px;
    }

    .action-btn.primary {
        background: var(--blue-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(33, 147, 176, 0.3);
    }

    .action-btn.primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(33, 147, 176, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-btn.secondary {
        background: white;
        color: #2193b0;
        border: 2px solid #2193b0;
    }

    .action-btn.secondary:hover {
        background: var(--blue-gradient);
        color: white;
        border-color: transparent;
        transform: translateY(-3px);
        text-decoration: none;
    }

    /* Books Table Styles */
    .books-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(33, 147, 176, 0.1);
        margin-top: 40px;
        border: 1px solid rgba(33, 147, 176, 0.1);
    }

    .books-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .books-table thead {
        background: var(--blue-gradient);
        color: white;
    }

    .books-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .books-table td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .books-table tbody tr {
        transition: all 0.3s ease;
    }

    .books-table tbody tr:hover {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f7ff 100%);
        transform: scale(1.01);
    }

    .book-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-mystery {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }

    .badge-fiction {
        background: var(--blue-gradient);
        color: white;
    }

    .badge-romance {
        background: linear-gradient(135deg, #e91e63 0%, #f48fb1 100%);
        color: white;
    }

    .badge-scifi {
        background: var(--blue-dark-gradient);
        color: white;
    }

    .badge-biography {
        background: var(--cyan-gradient);
        color: white;
    }

    .book-actions {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-view {
        background: var(--blue-light-gradient);
        color: white;
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
        color: white;
    }

    .btn-action:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .category-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 16px;
        background: white;
        cursor: pointer;
        box-shadow: 0 5px 20px rgba(33, 147, 176, 0.1);
        border: 1px solid rgba(33, 147, 176, 0.1);
    }

    .category-card:hover {
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 15px 35px rgba(33, 147, 176, 0.2);
    }

    .category-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: var(--blue-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        transition: transform 0.3s;
        box-shadow: 0 8px 20px rgba(33, 147, 176, 0.3);
    }

    .category-card:hover .category-icon {
        transform: rotate(360deg) scale(1.1);
    }

    .animated-progress {
        height: 12px;
        border-radius: 20px;
        background: #e9ecef;
        overflow: hidden;
    }

    .animated-progress .progress-bar {
        border-radius: 20px;
        background: var(--blue-gradient);
        animation: progressLoad 1.5s ease-in-out;
        box-shadow: 0 2px 8px rgba(33, 147, 176, 0.3);
    }

    @keyframes progressLoad {
        from { width: 0; }
    }

    .category-name {
        font-weight: 700;
        background: var(--blue-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-top: 10px;
        font-size: 1.1rem;
    }

    .category-percentage {
        font-weight: 700;
        color: #2193b0;
        font-size: 1.1rem;
    }

    .btn-outline-primary {
        border: 2px solid #2193b0;
        color: #2193b0;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: var(--blue-gradient);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(33, 147, 176, 0.3);
    }

    @media (max-width: 768px) {
        .welcome-title {
            font-size: 2rem;
        }

        .stat-number {
            font-size: 2rem;
        }
        
        .icon-container {
            width: 60px;
            height: 60px;
        }

        .books-table {
            font-size: 0.85rem;
        }

        .books-table th,
        .books-table td {
            padding: 10px;
        }

        .action-btn {
            padding: 12px 20px;
            font-size: 0.9rem;
        }
    }
</style>

<div class="container dashboard-container py-4">
    <!-- Welcome Hero Section -->
    <div class="welcome-hero">
        <div class="welcome-hero-content">
            <h1 class="welcome-title">
                📚 Welcome to Your Library
            </h1>
            <p class="welcome-subtitle">
                Access thousands of books, manage your collection, and explore new genres
            </p>
            
            <!-- Welcome Features Grid -->
            <div class="welcome-features">
                <div class="welcome-feature">
                    <div class="welcome-feature-icon">📖</div>
                    <div class="welcome-feature-title">Browse Books</div>
                    <div class="welcome-feature-desc">
                        Explore our extensive collection across various genres
                    </div>
                </div>
                <div class="welcome-feature">
                    <div class="welcome-feature-icon">🔖</div>
                    <div class="welcome-feature-title">Manage Collection</div>
                    <div class="welcome-feature-desc">
                        Track inventory and manage your library efficiently
                    </div>
                </div>
                <div class="welcome-feature">
                    <div class="welcome-feature-icon">⭐</div>
                    <div class="welcome-feature-title">Analytics</div>
                    <div class="welcome-feature-desc">
                        View statistics and insights about your collection
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="text-center mb-4">
        <a href="{{ route('books.create') }}" class="action-btn primary">
            ➕ Add New Book
        </a>
        <a href="{{ route('books.index') }}" class="action-btn secondary">
            📚 View All Books
        </a>
        <a href="{{ route('books.trash') }}" class="btn btn-secondary">
        <i class="fas fa-trash-alt"></i> View Trash
</a>
    </div>

    <hr class="custom-divider">

    <!-- Statistics Cards -->
    <div class="mb-5">
        <h2 class="dashboard-title mb-2">
            📊 Library Statistics
        </h2>
        <p class="text-muted ms-2">Overview of your library collection</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-4 text-center shadow-lg dash-card border-0">
                <div class="icon-container primary">
                    <div class="fs-1">📘</div>
                </div>
                <p class="card-label">Total Books</p>
                <h2 class="stat-number">{{ $totalBooks }}</h2>
                <p class="text-muted small mt-2">Unique titles in collection</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center shadow-lg dash-card border-0">
                <div class="icon-container success">
                    <div class="fs-1">📦</div>
                </div>
                <p class="card-label">Total Quantity</p>
                <h2 class="stat-number">{{ $totalQuantity }}</h2>
                <p class="text-muted small mt-2">Total book copies available</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center shadow-lg dash-card border-0">
                <div class="icon-container warning">
                    <div class="fs-1">📊</div>
                </div>
                <p class="card-label">Stock Status</p>
                <div class="mt-3">
                    <span class="status-badge success">
                        ✓ Healthy: {{ $healthyStockPercent }}%
                    </span>
                    <span class="status-badge danger">
                        ⚠ Low: {{ $lowStockPercent }}%
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Books Section -->
    <div class="books-section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="dashboard-title">📚 Recent Books</h3>
            <a href="{{ route('books.index') }}" class="btn btn-outline-primary">View All →</a>
        </div>

        <div class="table-responsive">
            <table class="books-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBooks ?? [] as $book)
                    <tr>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author }}</td>
                        <td>
                            <span class="book-badge badge-{{ strtolower($book->category) }}">
                                {{ $book->category }}
                            </span>
                        </td>
                        <td>{{ $book->quantity }}</td>
                        <td><strong>₱{{ number_format($book->price, 2) }}</strong></td>
                        <td>
                            <div class="book-actions">
                                <a href="{{ route('books.show', $book) }}" class="btn-action btn-view" title="View">👁️</a>
                                <a href="{{ route('books.edit', $book) }}" class="btn-action btn-edit" title="Edit">✏️</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Delete">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <p class="text-muted">No books in your collection yet. Add your first book!</p>
                            <a href="{{ route('books.create') }}" class="action-btn primary mt-3">
                                ➕ Add Your First Book
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <hr class="custom-divider">

    <!-- Category Distribution -->
    @if(isset($categories) && count($categories) > 0)
    <div class="mb-4">
        <h3 class="dashboard-title">📂 Category Distribution</h3>
        <p class="text-muted ms-2">Books organized by category</p>
    </div>

    <div class="row g-4">
        @foreach ($categories as $cat)
        <div class="col-md-3 col-sm-6">
            <div class="card p-4 text-center shadow-sm border-0 category-card">
                <div class="category-icon">
                    <span>📗</span>
                </div>
                <h5 class="category-name">{{ $cat->category }}</h5>
                <p class="text-muted mb-3">{{ $cat->total }} books</p>
                <div class="animated-progress mb-2">
                    <div class="progress-bar" 
                         style="width: {{ $cat->percentage }}%;">
                    </div>
                </div>
                <p class="category-percentage mb-0">{{ $cat->percentage }}%</p>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection