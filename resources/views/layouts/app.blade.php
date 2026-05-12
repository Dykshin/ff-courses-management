<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FFMS - Football Field Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Fallback styles in case Tailwind fails */
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        .nav-fallback { background: #4f46e5; color: white; padding: 1rem; display: flex; gap: 1rem; align-items: center; }
        .nav-fallback a { color: #e0e7ff; text-decoration: none; font-weight: 500; }
        .nav-fallback a:hover { color: white; }
        .nav-fallback .logo { font-weight: 800; font-size: 1.25rem; margin-right: 1rem; }
        .header-fallback { background: white; padding: 1rem 2rem; border-bottom: 1px solid #e5e7eb; }
        .container-fallback { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .btn-primary-fallback { background: #4f46e5; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; display: inline-block; }
    </style>
</head>
<body class="h-full">
    <div class="min-h-full">
        <!-- Main Navigation -->
        <nav class="bg-indigo-600 nav-fallback">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 w-full flex items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0 text-white font-bold text-xl tracking-wider logo">
                        DuyNH <span class="font-light text-indigo-200">Soccer</span>
                    </div>
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100' }} rounded-md px-3 py-2 text-sm font-medium">Đặt sân</a>
                        <a href="{{ route('fields.index') }}" class="{{ request()->routeIs('fields.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100' }} rounded-md px-3 py-2 text-sm font-medium">Sân bóng</a>
                        <a href="{{ route('price-rates.index') }}" class="{{ request()->routeIs('price-rates.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100' }} rounded-md px-3 py-2 text-sm font-medium">Quản lý giá</a>
                        <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100' }} rounded-md px-3 py-2 text-sm font-medium">Khách hàng</a>
                    </div>
                </div>
            </div>
        </nav>

        <header class="bg-white shadow-sm header-fallback">
            <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-bold leading-tight tracking-tight text-gray-900">@yield('header', 'Tổng quan')</h1>
            </div>
        </header>

        <main>
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8 container-fallback">
                @if(session('success'))
                    <div class="mb-4 rounded-md bg-green-50 p-4 border border-green-200" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 1rem; margin-bottom: 1rem; border-radius: 0.375rem;">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 rounded-md bg-red-50 p-4 border border-red-200" style="background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; margin-bottom: 1rem; border-radius: 0.375rem;">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
