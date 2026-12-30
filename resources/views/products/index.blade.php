@extends('layouts.app')

@section('title', 'كتالوج السلع - رَصد')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">السلع والأسعار المرجعية</h1>
    <a href="{{ route('reports.create') }}" class="btn btn-primary">+ إرسال بلاغ سعر</a>
</div>

<form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ابحث باسم السلعة أو التصنيف...">
    </div>
    <div class="col-md-4">
        <select name="category_id" class="form-select">
            <option value="">كل التصنيفات</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-dark w-100">تصفية</button>
    </div>
</form>

<div class="row g-3">
    @forelse ($products as $product)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                    <h2 class="h5 card-title">{{ $product->name }}</h2>
                    <p class="text-muted mb-1">الوحدة: {{ $product->unit }}</p>
                    <p class="fs-5 fw-bold text-success mb-2">{{ number_format($product->current_price, 2) }}</p>
                    <small class="text-muted d-block mb-3">بلاغات معتمدة: {{ $product->approved_reports_count }}</small>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">التفاصيل</a>
                    <a href="{{ route('reports.create', ['product_id' => $product->id]) }}" class="btn btn-outline-success btn-sm">إبلاغ عن سعر</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">لا توجد سلع مطابقة.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection