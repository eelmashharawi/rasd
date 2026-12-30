@extends('layouts.app')

@section('title', 'إرسال بلاغ سعر - رَصد')

@section('content')
<h1 class="h3 mb-3">إرسال بلاغ سعر جديد</h1>

<form method="POST" action="{{ route('reports.store') }}" class="card shadow-sm p-4">
    @csrf
    <div class="mb-3">
        <label class="form-label">السلعة</label>
        <select name="product_id" class="form-select" required>
            <option value="">اختر السلعة</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected(old('product_id', $selectedProductId) == $product->id)>
                    {{ $product->name }} ({{ $product->unit }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label">السعر المُبلّغ</label>
            <input type="number" step="0.01" name="reported_price" value="{{ old('reported_price') }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">المنطقة</label>
            <select name="region" class="form-select" required>
                @foreach ($regions as $key => $label)
                    <option value="{{ $key }}" @selected(old('region') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">اسم المتجر (اختياري)</label>
        <input type="text" name="store_name" value="{{ old('store_name') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">ملاحظات (اختياري)</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">إرسال البلاغ</button>
</form>
@endsection