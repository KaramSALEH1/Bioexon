<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'servicesCount' => Service::count(),
            'productsCount' => Product::count(),
            'categoriesCount' => Category::count(),
        ]);
    }
}
