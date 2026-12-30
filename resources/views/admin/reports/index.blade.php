@extends('layouts.app')

@section('title', 'مراجعة البلاغات - رَصد')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">مراجعة بلاغات الأسعار</h1>
    <div class="btn-group">
        <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="btn btn-outline-warning {{ $status === 'pending' ? 'active' : '' }}">معلق</a>
        <a href="{{ route('admin.reports.index', ['status' => 'approved']) }}" class="btn btn-outline-success {{ $status === 'approved' ? 'active' : '' }}">معتمد</a>
        <a href="{{ route('admin.reports.index', ['status' => 'rejected']) }}" class="btn btn-outline-danger {{ $status === 'rejected' ? 'active' : '' }}">مرفوض</a>
    </div>
</div>

<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-bordered mb-0">
        <thead>
            <tr>
                <th>السلعة</th>
                <th>السعر المُبلّغ</th>
                <th>المنطقة</th>
                <th>المتجر</th>
                <th>الحالة</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>{{ $report->product->name }}</td>
                    <td>{{ number_format($report->reported_price, 2) }}</td>
                    <td>{{ $report->region }}</td>
                    <td>{{ $report->store_name ?? '-' }}</td>
                    <td>{{ $report->status }}</td>
                    <td class="d-flex gap-1">
                        @if ($report->status === 'pending')
                            <form method="POST" action="{{ route('admin.reports.approve', $report) }}">
                                @csrf
                                <button class="btn btn-success btn-sm">اعتماد</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reports.reject', $report) }}">
                                @csrf
                                <button class="btn btn-danger btn-sm">رفض</button>
                            </form>
                        @else
                            <span class="text-muted small">تمت المراجعة</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">لا توجد بلاغات في هذه الحالة.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $reports->links() }}</div>
@endsection