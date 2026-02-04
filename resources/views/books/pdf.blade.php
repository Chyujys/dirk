<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Books List Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        .header h1 {
            color: #667eea;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header .subtitle {
            color: #666;
            font-size: 12px;
        }

        .report-info {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .report-info table {
            width: 100%;
        }

        .report-info td {
            padding: 3px 0;
            font-size: 9px;
        }

        .report-info .label {
            font-weight: bold;
            color: #667eea;
            width: 120px;
        }

        .filters-section {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #e7f3ff;
            border-left: 4px solid #0066cc;
        }

        .filters-section h3 {
            font-size: 12px;
            color: #0066cc;
            margin-bottom: 5px;
        }

        .filter-item {
            display: inline-block;
            background: white;
            padding: 4px 10px;
            margin: 3px;
            border-radius: 12px;
            font-size: 9px;
            border: 1px solid #0066cc;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .data-table thead {
            background-color: #667eea;
            color: white;
        }

        .data-table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
        }

        .data-table td {
            padding: 6px 5px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 9px;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:hover {
            background-color: #e7f3ff;
        }

        .isbn-code {
            font-family: 'Courier New', monospace;
            background: #f0f0f0;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 8px;
        }

        .category-badge {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
        }

        .row-number {
            display: inline-block;
            width: 22px;
            height: 22px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 22px;
            font-weight: bold;
            font-size: 9px;
        }

        .summary {
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .summary-item {
            display: inline-block;
            margin-right: 20px;
            font-size: 10px;
        }

        .summary-item strong {
            color: #667eea;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #666;
            padding: 10px 0;
            border-top: 1px solid #e0e0e0;
        }

        .page-number:after {
            content: counter(page);
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .no-books {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>📚 Library Books Collection Report</h1>
        <div class="subtitle">Complete listing of all books in the library system</div>
    </div>

    <!-- Report Info -->
    <div class="report-info">
        <table>
            <tr>
                <td class="label">Generated Date:</td>
                <td>{{ date('F d, Y') }}</td>
                <td class="label">Generated Time:</td>
                <td>{{ date('h:i A') }}</td>
            </tr>
            <tr>
                <td class="label">Total Books:</td>
                <td>{{ $books->count() }}</td>
                <td class="label">Report Type:</td>
                <td>{{ !empty($filters) ? 'Filtered' : 'Complete' }} Listing</td>
            </tr>
        </table>
    </div>

    <!-- Active Filters -->
    @if(!empty($filters) && count(array_filter($filters)))
    <div class="filters-section">
        <h3>🔍 Active Filters Applied:</h3>
        @if(!empty($filters['search']))
            <span class="filter-item">Search: "{{ $filters['search'] }}"</span>
        @endif
        @if(!empty($filters['category']))
            <span class="filter-item">Category: {{ $filters['category'] }}</span>
        @endif
        @if(!empty($filters['year']))
            <span class="filter-item">Year: {{ $filters['year'] }}</span>
        @endif
        @if(!empty($filters['availability']))
            <span class="filter-item">
                {{ $filters['availability'] == 'in_stock' ? 'In Stock Only' : 'Out of Stock' }}
            </span>
        @endif
        @if(!empty($filters['sort']))
            <span class="filter-item">Sorted</span>
        @endif
    </div>
    @endif

    <!-- Books Table -->
    @if($books->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 25%;">Title</th>
                <th style="width: 18%;">Author</th>
                <th style="width: 12%;">ISBN</th>
                <th style="width: 12%;">Category</th>
                <th style="width: 7%;">Qty</th>
                <th style="width: 10%;">Price</th>
                <th style="width: 8%;">Year</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $index => $book)
            <tr>
                <td class="text-center">
                    <span class="row-number">{{ $index + 1 }}</span>
                </td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td><span class="isbn-code">{{ $book->isbn }}</span></td>
                <td><span class="category-badge">{{ $book->category }}</span></td>
                <td class="text-center">{{ $book->quantity }}</td>
                <td class="text-right">₱{{ number_format($book->price, 2) }}</td>
                <td class="text-center">{{ $book->publication_year }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-item">
            <strong>Total Books:</strong> {{ $books->count() }}
        </div>
        <div class="summary-item">
            <strong>Total Quantity:</strong> {{ $books->sum('quantity') }}
        </div>
        <div class="summary-item">
            <strong>Total Value:</strong> ₱{{ number_format($books->sum(function($book) { 
                return $book->price * $book->quantity; 
            }), 2) }}
        </div>
        <div class="summary-item">
            <strong>In Stock:</strong> {{ $books->where('quantity', '>', 0)->count() }}
        </div>
        <div class="summary-item">
            <strong>Out of Stock:</strong> {{ $books->where('quantity', '=', 0)->count() }}
        </div>
    </div>
    @else
    <div class="no-books">
        <h3>No Books Found</h3>
        <p>No books match the current filter criteria.</p>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <div>Library Management System | Generated on {{ date('F d, Y \a\t h:i A') }}</div>
        <div>Page <span class="page-number"></span></div>
    </div>
</body>
</html>