<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PriceReport;
use App\Models\Product;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index()
    {
        return view('assistant.index');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $question = trim($request->input('question'));
        $reply = $this->generateReply($question);

        return response()->json([
            'reply' => $reply,
        ]);
    }

    private function generateReply(string $q): string
    {
        $text = mb_strtolower($q, 'UTF-8');

        if (str_contains($text, 'كم') && (str_contains($text, 'منتج') || str_contains($text, 'سلعة'))) {
            $count = Product::count();
            return "يوجد حالياً **{$count}** منتج مسجّل في قاعدة بيانات رَصد.";
        }

        if (str_contains($text, 'كم') && (str_contains($text, 'صنف') || str_contains($text, 'قسم') || str_contains($text, 'فئة'))) {
            $count = Category::count();
            return "يوجد حالياً **{$count}** أصناف/فئات في النظام.";
        }

        if (str_contains($text, 'أرخص') || str_contains($text, 'ارخص')) {
            $product = Product::whereNotNull('current_price')
                ->orderBy('current_price', 'asc')
                ->first();

            if ($product) {
                $unit = $product->unit ? " ({$product->unit})" : '';
                return "أرخص منتج مسجّل حالياً هو **{$product->name}**{$unit} بسعر **{$product->current_price}**.";
            }
            return "لا توجد منتجات بأسعار مسجّلة حالياً.";
        }

        if (str_contains($text, 'أغلى') || str_contains($text, 'اغلى')) {
            $product = Product::whereNotNull('current_price')
                ->orderBy('current_price', 'desc')
                ->first();

            if ($product) {
                $unit = $product->unit ? " ({$product->unit})" : '';
                return "أغلى منتج مسجّل حالياً هو **{$product->name}**{$unit} بسعر **{$product->current_price}**.";
            }
            return "لا توجد منتجات بأسعار مسجّلة حالياً.";
        }

        if (str_contains($text, 'بلاغ') || str_contains($text, 'بلاغات')) {
            $total = PriceReport::count();
            $pending = PriceReport::where('status', 'pending')->count();
            $approved = PriceReport::where('status', 'approved')->count();
            return "إجمالي البلاغات: **{$total}** (قيد المراجعة: **{$pending}**، معتمدة: **{$approved}**).";
        }

        $products = Product::select('id', 'category_id', 'name', 'unit', 'current_price')->get();
        foreach ($products as $product) {
            $name = mb_strtolower($product->name, 'UTF-8');
            if ($name !== '' && str_contains($text, $name)) {
                $unit = $product->unit ? " ({$product->unit})" : '';
                return "المنتج **{$product->name}**{$unit} سعره الحالي **{$product->current_price}**.";
            }
        }

        return "أهلاً بك في مساعد رَصد الذكي! يمكنك سؤالي مثلاً:\n• كم عدد المنتجات؟\n• كم عدد الأصناف؟\n• ما هو أرخص منتج؟\n• ما هو أغلى منتج؟\n• كم عدد البلاغات؟\n• أو اكتب اسم منتج لمعرفة سعره الحالي.";
    }
}