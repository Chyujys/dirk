@extends('layouts.app')
@section('title', 'Book Details')
@section('content')
<style>
    /* Main container animation */
    .details-container {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Enhanced card design */
    .book-details-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        overflow: hidden;
        background: white;
    }

    /* Gradient header with pattern */
    .book-details-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 35px;
        position: relative;
        overflow: hidden;
    }

    .book-details-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .book-details-header h4 {
        margin: 0;
        font-weight: 700;
        font-size: 1.8rem;
        position: relative;
        z-index: 1;
    }

    .book-details-header .btn {
        position: relative;
        z-index: 1;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        border: 2px solid white;
        transition: all 0.3s;
        margin-left: 8px;
    }

    .book-details-header .btn-warning {
        background: white;
        color: #f39c12;
        border-color: white;
    }

    .book-details-header .btn-warning:hover {
        background: #f39c12;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .book-details-header .btn-danger {
        background: white;
        color: #e74c3c;
        border-color: white;
    }

    .book-details-header .btn-danger:hover {
        background: #e74c3c;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
    }

    /* Enhanced body */
    .book-details-body {
        padding: 40px 35px;
    }

    /* Detail row styling */
    .detail-row {
        padding: 20px 0;
        border-bottom: 1px solid #f1f3f5;
        transition: all 0.3s;
        border-radius: 12px;
        margin-bottom: 10px;
    }

    .detail-row:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #fff5f8 100%);
        padding-left: 20px;
        padding-right: 20px;
        border-bottom-color: transparent;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }

    .detail-row:last-of-type {
        border-bottom: none;
    }

    /* Label styling */
    .detail-label {
        font-weight: 700;
        color: #495057;
        font-size: 1.05rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-label i {
        color: #667eea;
        font-size: 1.2rem;
    }

    /* Value styling */
    .detail-value {
        font-size: 1.1rem;
        color: #2d3748;
        display: flex;
        align-items: center;
    }

    /* Title special styling */
    .book-title-display {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ISBN code styling */
    .isbn-display {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 10px 20px;
        border-radius: 12px;
        font-family: 'Courier New', monospace;
        font-weight: 700;
        font-size: 1.1rem;
        border: 2px solid #dee2e6;
        display: inline-block;
    }

    /* Category badge */
    .category-badge-large {
        display: inline-block;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        box-shadow: 0 5px 20px rgba(67, 233, 123, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    /* Quantity badge */
    .quantity-badge-large {
        display: inline-block;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        color: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .quantity-badge-large.available {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .quantity-badge-large.out-of-stock {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    /* Price styling */
    .price-display {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Year badge */
    .year-badge-large {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 10px 25px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    /* Metadata section */
    .metadata-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 16px;
        padding: 25px;
        margin-top: 30px;
    }

    .metadata-row {
        padding: 12px 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .metadata-row i {
        color: #667eea;
        font-size: 1.3rem;
    }

    .metadata-label {
        font-weight: 600;
        color: #6c757d;
        min-width: 140px;
    }

    .metadata-value {
        color: #495057;
    }

    /* Divider */
    .elegant-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, #667eea, transparent);
        border: none;
        margin: 35px 0;
    }

    /* Back button */
    .back-button {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 15px 40px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s;
        box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .back-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(79, 172, 254, 0.4);
        background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
    }

    /* Icon decorations */
    .detail-icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    /* Stock status indicator */
    .stock-indicator {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .stock-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        animation: blink 1.5s infinite;
    }

    .stock-dot.available {
        background: #43e97b;
        box-shadow: 0 0 15px rgba(67, 233, 123, 0.6);
    }

    .stock-dot.out-of-stock {
        background: #f5576c;
        box-shadow: 0 0 15px rgba(245, 87, 108, 0.6);
    }

    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .book-details-header h4 {
            font-size: 1.4rem;
        }
        
        .book-title-display {
            font-size: 1.2rem;
        }
        
        .price-display {
            font-size: 1.5rem;
        }
        
        .detail-label, .detail-value {
            font-size: 1rem;
        }
    }
</style>

<div class="row justify-content-center details-container">
    <div class="col-md-10 col-lg-9">
        <div class="card book-details-card">
            <!-- Header -->
            <div class="card-header book-details-header d-flex justify-content-between align-items-center flex-wrap">
                <h4>
                    <i class="bi bi-book-fill"></i> Book Details
                </h4>
                <div class="mt-2 mt-md-0">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('⚠️ Are you sure you want to delete this book?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body book-details-body">
                <!-- Title -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-bookmark-star"></i>
                        </div>
                        Title
                    </div>
                    <div class="col-md-8 detail-value">
                        <span class="book-title-display">{{ $book->title }}</span>
                    </div>
                </div>

                <!-- Author -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        Author
                    </div>
                    <div class="col-md-8 detail-value">
                        {{ $book->author }}
                    </div>
                </div>

                <!-- ISBN -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-upc-scan"></i>
                        </div>
                        ISBN
                    </div>
                    <div class="col-md-8 detail-value">
                        <code class="isbn-display">{{ $book->isbn }}</code>
                    </div>
                </div>

                <!-- Category -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                        Category
                    </div>
                    <div class="col-md-8 detail-value">
                        <span class="category-badge-large">{{ $book->category }}</span>
                    </div>
                </div>

                <!-- Publication Year -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        Publication Year
                    </div>
                    <div class="col-md-8 detail-value">
                        <span class="year-badge-large">{{ $book->publication_year }}</span>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-boxes"></i>
                        </div>
                        Quantity
                    </div>
                    <div class="col-md-8 detail-value">
                        @if($book->quantity > 0)
                            <div class="stock-indicator">
                                <span class="stock-dot available"></span>
                                <span class="quantity-badge-large available">
                                    {{ $book->quantity }} Available
                                </span>
                            </div>
                        @else
                            <div class="stock-indicator">
                                <span class="stock-dot out-of-stock"></span>
                                <span class="quantity-badge-large out-of-stock">
                                    Out of Stock
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Price -->
                <div class="row detail-row align-items-center">
                    <div class="col-md-4 detail-label">
                        <div class="detail-icon-wrapper">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                        Price
                    </div>
                    <div class="col-md-8 detail-value">
                        <span class="price-display">₱{{ number_format($book->price, 2) }}</span>
                    </div>
                </div>

                <hr class="elegant-divider">

                <!-- Metadata Section -->
                <div class="metadata-section">
                    <div class="metadata-row">
                        <i class="bi bi-clock-history"></i>
                        <span class="metadata-label">Created</span>
                        <span class="metadata-value">{{ $book->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="metadata-row">
                        <i class="bi bi-arrow-repeat"></i>
                        <span class="metadata-label">Last Updated</span>
                        <span class="metadata-value">{{ $book->updated_at->format('M d, Y h:i A') }}</span>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-4 text-center">
                    <a href="{{ route('books.index') }}" class="back-button">
                        <i class="bi bi-arrow-left-circle"></i>
                        Back to Library
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection