<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'رَصد - متابعة الأسعار')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">رَصد</a>
        <div class="navbar-nav gap-2">
            <a class="nav-link" href="{{ route('products.index') }}">السلع</a>
            <a class="nav-link" href="{{ route('reports.create') }}">إرسال بلاغ سعر</a>
            <a class="nav-link" href="{{ route('admin.catalog.index') }}">إدارة الكتالوج</a>
            <a class="nav-link" href="{{ route('admin.reports.index') }}">مراجعة البلاغات</a>
        </div>
    </div>
</nav>

<main class="container mb-5">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>