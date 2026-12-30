<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with('category')
            ->withCount([
                'priceReports as approved_reports_count' => fn ($q) => $q->where('status', 'approved'),
            ]);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $products = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        $product->load('category');

        $approvedReports = $product->priceReports()
            ->with('reporter:id,name')
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);

        $averageApprovedPrice = $product->priceReports()
            ->where('status', 'approved')
            ->avg('reported_price');

        return view('products.show', compact('product', 'approvedReports', 'averageApprovedPrice'));
    }
}