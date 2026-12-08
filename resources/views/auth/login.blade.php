@extends('layouts.app')
@section('title', 'دخول المشرفين والمعلمين')
@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-6xl items-center justify-center px-5 py-12"><div class="w-full max-w-md rounded-2xl border border-border bg-white p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-primary">تسجيل الدخول</h1><p class="mb-7 mt-2 text-sm leading-7 text-muted">هذه الصفحة مخصصة للمشرفين والمعلمين.</p>
    <form method="post" action="{{ route('login.store') }}" class="space-y-4">@csrf
        <label class="block text-sm font-semibold" for="username">اسم المستخدم</label><input class="h-12 w-full rounded-lg border border-border px-4" id="username" name="username" autocomplete="username" required>
        @error('username')<p class="text-sm text-danger" role="alert">{{ $message }}</p>@enderror
        <label class="block text-sm font-semibold" for="password">كلمة المرور</label><input class="h-12 w-full rounded-lg border border-border px-4" id="password" type="password" name="password" autocomplete="current-password" required>
        <button class="h-12 w-full rounded-lg bg-primary font-bold text-white hover:bg-primary-hover">دخول</button>
    </form>
</div></section>
@endsection
