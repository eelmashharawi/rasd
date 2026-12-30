@extends('layouts.app')

@section('title', 'إدارة الكتالوج - رَصد')

@section('content')
<h1 class="h3 mb-4">إدارة التصنيفات والسلع</h1>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="card shadow-sm p-3">
            @csrf
            <h2 class="h5">إضافة تصنيف</h2>
            <div class="mb-2">
                <input type="text" name="name" class="form-control" placeholder="اسم التصنيف" required>
            </div>
            <div class="mb-2">
                <input type="text" name="description" class="form-control" placeholder="الوصف (اختياري)">
            </div>
            <button class="btn btn-primary btn-sm">حفظ التصنيف</button>
        </form>
    </div>

    <div class="col-md-6">
        <form method="POST" action="{{ route('admin.products.store') }}" class="card shadow-sm p-3">
            @csrf
            <h2 class="h5">إضافة سلعة</h2>
            <div class="mb-2">
                <select name="category_id" class="form-select" required>
                    <option value="">اختر التصنيف</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="اسم السلعة" required></div>
                <div class="col-md-3"><input type="text" name="unit" class="form-control" placeholder="الوحدة" required></div>
                <div class="col-md-3"><input type="number" step="0.01" name="current_price" class="form-control" placeholder="السعر" required></div>
            </div>
            <button class="btn btn-success btn-sm">حفظ السلعة</button>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">التصنيفات</div>
    <table class="table mb-0">
        <thead><tr><th>الاسم</th><th>عدد السلع</th><th>إجراء</th></tr></thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card shadow-sm">
    <div class="card-header fw-bold">السلع وتحديث السعر المرجعي</div>
    <table class="table mb-0">
        <thead><tr><th>السلعة</th><th>التصنيف</th><th>السعر الحالي</th><th>تحديث</th></tr></thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.products.price.update', $product) }}" class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" step="0.01" name="current_price" value="{{ $product->current_price }}" class="form-control form-control-sm w-auto">
                            <button class="btn btn-dark btn-sm">تحديث</button>
                        </form>
                    </td>
                    <td><a href="{{ route('products.show', $product) }}" class="btn btn-link btn-sm">عرض</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection