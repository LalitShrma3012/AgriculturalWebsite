<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Enquiry;

class DashboardController extends Controller
{
    public function index()
    {
        // Product statistics
        $totalProducts = Product::count();

        // Enquiry statistics
        $totalEnquiries = Enquiry::count();

        $pendingEnquiries = Enquiry::where('status', 'pending')->count();

        $resolvedEnquiries = Enquiry::where('status', 'resolved')->count();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalEnquiries',
            'pendingEnquiries',
            'resolvedEnquiries'
        ));
    }
}
