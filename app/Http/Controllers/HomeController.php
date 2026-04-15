<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use App\Models\Rental;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with available tools
     */
    public function index()
    {
        // Ambil semua alat yang tersedia (tidak dibatasi 6)
        $tools = Tool::with('category')
                    ->where('status', 'available')
                    ->where('stock_available', '>', 0)
                    ->orderBy('created_at', 'desc')
                    ->get(); // get() bukan take(6)
        
        // Hitung statistik REAL dari database
        $stats = [
            'total_tools' => Tool::count(),
            'available_tools' => Tool::where('status', 'available')
                                    ->where('stock_available', '>', 0)
                                    ->count(),
            'total_categories' => Category::count(),
            'successful_rentals' => Rental::whereIn('status', ['completed', 'returned'])
                                        ->count()
        ];
        
        return view('welcome', compact('tools', 'stats'));
    }
}