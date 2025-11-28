<?php

namespace App\Http\Controllers;

use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalQuantity = Book::sum('quantity');

        // Categorize
        $categories = Book::select('category')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category')
            ->get();

        // Calculate percentage per category
        foreach ($categories as $cat) {
            $cat->percentage = $totalBooks > 0 
                ? round(($cat->total / $totalBooks) * 100, 2)
                : 0;
        }

        // Stock health
        $lowStock = Book::where('quantity', '<=', 5)->count();
        $healthyStock = Book::where('quantity', '>', 5)->count();

        $lowStockPercent = $totalBooks > 0 ? round(($lowStock / $totalBooks) * 100, 2) : 0;
        $healthyStockPercent = $totalBooks > 0 ? round(($healthyStock / $totalBooks) * 100, 2) : 0;

        return view('dashboard.index', compact(
            'totalBooks',
            'totalQuantity',
            'categories',
            'lowStockPercent',
            'healthyStockPercent'
        ));
    }
}
