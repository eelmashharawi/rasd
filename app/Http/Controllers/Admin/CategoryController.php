<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        $products = Product::with('category')->orderBy('name')->get();

        return view('admin.catalog.index', compact('categories', 'products'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Category::create($validated);

        return back()->with('status', 'تم إضافة التصنيف بنجاح.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        try {
            $category->delete();

            return back()->with('status', 'تم حذف التصنيف بنجاح.');
        } catch (QueryException) {
            return back()->withErrors([
                'category' => 'لا يمكن حذف التصنيف لارتباطه بسلع مسجلة.',
            ]);
        }
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:30'],
            'current_price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
        ]);

        Product::create($validated);

        return back()->with('status', 'تم إضافة السلعة بنجاح.');
    }

    public function updateProductPrice(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'current_price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
        ]);

        $product->update($validated);

        return back()->with('status', 'تم تحديث السعر المرجعي للسلعة.');
    }
}