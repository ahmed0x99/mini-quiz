@extends('layouts.app')
@section('title', 'تحديث كلمة المرور')
@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-6xl items-center justify-center px-5 py-12"><div class="w-full max-w-md rounded-2xl border border-border bg-white p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-primary">حدّث كلمة المرور</h1><p class="mb-7 mt-2 text-sm leading-7 text-muted">يلزم تعيين كلمة مرور جديدة قبل استخدام لوحة الإدارة.</p>
    <form method="post" action="{{ route('password.update') }}" class="space-y-4">@csrf @method('PUT')
        <label class="block text-sm font-semibold" for="current_password">كلمة المرور الحالية</label><input class="h-12 w-full rounded-lg border border-border px-4" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
        @error('current_password')<p class="text-sm text-danger" role="alert">{{ $message }}</p>@enderror
        <label class="block text-sm font-semibold" for="password">كلمة المرور الجديدة</label><input class="h-12 w-full rounded-lg border border-border px-4" id="password" name="password" type="password" autocomplete="new-password" minlength="12" required>
        <label class="block text-sm font-semibold" for="password_confirmation">تأكيد كلمة المرور</label><input class="h-12 w-full rounded-lg border border-border px-4" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        @error('password')<p class="text-sm text-danger" role="alert">{{ $message }}</p>@enderror
        <button class="h-12 w-full rounded-lg bg-primary font-bold text-white hover:bg-primary-hover">حفظ كلمة المرور</button>
    </form>
</div></section>
@endsection
