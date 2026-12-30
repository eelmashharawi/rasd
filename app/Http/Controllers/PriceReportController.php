<?php

namespace App\Http\Controllers;

use App\Models\PriceReport;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceReportController extends Controller
{
    public function create(Request $request): View
    {
        $products = Product::with('category')->orderBy('name')->get();
        $selectedProductId = $request->integer('product_id') ?: null;

        $regions = [
            'north' => 'شمال غزة',
            'gaza' => 'مدينة غزة',
            'middle' => 'الوسطى',
            'khan_younis' => 'خان يونس',
            'rafah' => 'رفح',
        ];

        return view('reports.create', compact('products', 'selectedProductId', 'regions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'reported_price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'region' => ['required', 'in:north,gaza,middle,khan_younis,rafah'],
            'store_name' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        PriceReport::create([
            'product_id' => $validated['product_id'],
            'reported_by_user_id' => $request->user()?->id,
            'reported_price' => $validated['reported_price'],
            'region' => $validated['region'],
            'store_name' => $validated['store_name'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('products.show', $validated['product_id'])
            ->with('status', 'تم إرسال بلاغ السعر بنجاح وهو بانتظار مراجعة المشرف.');
    }
}