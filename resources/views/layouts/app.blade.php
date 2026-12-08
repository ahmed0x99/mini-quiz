<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام التقييم والاختبارات المصغّرة')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page text-ink antialiased">
    <header class="border-b border-border bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="{{ route('student.entry') }}" class="flex items-center gap-3 text-primary no-underline">
                <span class="grid size-10 place-items-center rounded-xl bg-primary text-lg font-bold text-white">م</span>
                <span><span class="block text-sm font-bold">نظام التقييم</span><span class="block text-xs text-muted">اختبار موحّد · إجابات نعم أو لا</span></span>
            </a>
            @auth
                <div class="flex items-center gap-4 text-sm">
                    <span class="hidden text-muted sm:inline">{{ auth()->user()->name }}</span>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="rounded-lg border border-border px-4 py-2 font-semibold hover:bg-page">تسجيل الخروج</button></form>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-primary hover:underline">دخول المشرفين والمعلمين</a>
            @endauth
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="mx-auto max-w-6xl px-5 py-8 text-center text-xs text-muted">منصة تقييم عربية · جميع الإجابات تحفظ بأمان</footer>
    @stack('scripts')
</body>
</html>
