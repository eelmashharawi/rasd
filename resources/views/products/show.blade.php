@extends('layouts.app')

@section('title', $product->name . ' - رَصد')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
        <h1 class="h3">{{ $product->name }}</h1>
        <p class="mb-1">الوحدة: <strong>{{ $product->unit }}</strong></p>
        <p class="mb-1">السعر المرجعي الحالي: <strong class="text-success">{{ number_format($product->current_price, 2) }}</strong></p>
        <p class="mb-3">متوسط الأسعار المعتمدة: <strong>{{ $averageApprovedPrice ? number_format($averageApprovedPrice, 2) : 'غير متوفر' }}</strong></p>
        <a href="{{ route('reports.create', ['product_id' => $product->id]) }}" class="btn btn-primary">إرسال بلاغ سعر لهذه السلعة</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">العودة للكتالوج</a>
    </div>
</div>

<h2 class="h5 mb-3">البلاغات المعتمدة</h2>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>السعر المُبلّغ</th>
                <th>المنطقة</th>
                <th>المتجر</th>
                <th>المُبلِغ</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($approvedReports as $report)
                <tr>
                    <td>{{ number_format($report->reported_price, 2) }}</td>
                    <td>{{ $report->region }}</td>
                    <td>{{ $report->store_name ?? '-' }}</td>
                    <td>{{ $report->reporter?->name ?? 'مستخدم' }}</td>
                    <td>{{ $report->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">لا توجد بلاغات معتمدة بعد.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $approvedReports->links() }}</div>
@endsection