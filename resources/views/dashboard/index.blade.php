@extends('layouts.app')
@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --warning-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --info-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .dash-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 20px;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
        border: 1px solid rgba(255,255,255,0.3);
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }
    
    .dash-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.5s;
    }
    
    .dash-card:hover::before {
        left: 100%;
    }
    
    .dash-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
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
        background: var(--primary-gradient);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .icon-container.success {
        background: var(--success-gradient);
        box-shadow: 0 10px 25px rgba(245, 87, 108, 0.4);
    }

    .icon-container.warning {
        background: var(--warning-gradient);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    .icon-container .fs-1 {
        filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
    }

    .category-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 16px;
        background: white;
        border: 2px solid transparent;
        background-clip: padding-box;
        position: relative;
        cursor: pointer;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 16px;
        padding: 2px;
        background: var(--info-gradient);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .category-card:hover::before {
        opacity: 1;
    }
    
    .category-card:hover {
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .animated-progress {
        height: 12px;
        border-radius: 20px;
        background: #e9ecef;
        overflow: hidden;
        position: relative;
    }

    .animated-progress .progress-bar {
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        animation: progressLoad 1.5s ease-in-out;
    }

    @keyframes progressLoad {
        from { width: 0; }
    }

    .animated-progress .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background: linear-gradient(90deg, 
            transparent, 
            rgba(255,255,255,0.5), 
            transparent
        );
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .dashboard-title {
        font-weight: 800;
        letter-spacing: -0.5px;
        background: var(--primary-gradient);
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
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .status-badge.success {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
    }

    .status-badge.danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
    }

    .category-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: var(--info-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        transition: transform 0.3s;
    }

    .category-card:hover .category-icon {
        transform: rotate(360deg) scale(1.1);
    }

    .custom-divider {
        height: 3px;
        background: linear-gradient(90deg, transparent, #667eea, transparent);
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

    .category-name {
        font-weight: 700;
        color: #2d3748;
        margin-top: 10px;
        font-size: 1.1rem;
    }

    .dashboard-container {
        padding: 2rem 0;
    }

    @media (max-width: 768px) {
        .stat-number {
            font-size: 2rem;
        }
        
        .icon-container {
            width: 60px;
            height: 60px;
        }
    }
</style>

<div class="container dashboard-container">
    <div class="mb-5">
        <h1 class="dashboard-title mb-2">
            📊 Library Dashboard
        </h1>
        <p class="text-muted ms-2">Overview of your library collection</p>
    </div>

    <div class="row g-4">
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

        <!-- Healthy Stock -->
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

    <hr class="custom-divider">

    <div class="mb-4">
        <h3 class="dashboard-title">📚 Category Distribution</h3>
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
                         style="width: {{ $cat->percentage }}%; background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);">
                    </div>
                </div>
                <p class="fw-bold mb-0" style="color: #43e97b;">{{ $cat->percentage }}%</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection