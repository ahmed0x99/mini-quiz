@extends('layouts.app')
@section('title', 'إضافة معلم')
@section('content')
<section class="mx-auto max-w-3xl px-5 py-10"><a href="{{ route('admin.teachers.index') }}" class="text-sm text-muted hover:underline">← العودة إلى حسابات المعلمين</a><h1 class="mb-3 mt-3 text-3xl font-bold text-primary">إضافة معلم</h1><p class="mb-7 leading-7 text-muted">أنشئ حساباً باسم مستخدم وكلمة مرور مؤقتة. سيُطلب من المعلم تغييرها عند أول دخول.</p>
    <form method="post" action="{{ route('admin.teachers.store') }}" class="space-y-5 rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8">@csrf
        <div><label for="name" class="mb-2 block font-semibold">اسم المعلم</label><input id="name" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" required class="h-12 w-full rounded-lg border border-border px-4">@error('name')<p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@enderror</div>
        <div><label for="username" class="mb-2 block font-semibold">اسم المستخدم</label><input id="username" name="username" value="{{ old('username') }}" maxlength="80" autocomplete="off" dir="ltr" required class="h-12 w-full rounded-lg border border-border px-4 text-start"><p class="mt-1 text-xs text-muted">استخدم أحرفاً إنجليزية أو أرقاماً أو شرطة أو شرطة سفلية.</p>@error('username')<p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@enderror</div>
        <div><label for="password" class="mb-2 block font-semibold">كلمة المرور المؤقتة</label><input id="password" name="password" type="password" minlength="12" autocomplete="new-password" required class="h-12 w-full rounded-lg border border-border px-4"><p class="mt-1 text-xs text-muted">12 حرفاً على الأقل. شاركها مع المعلم بطريقة آمنة.</p>@error('password')<p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@enderror</div>
        <div><label for="password_confirmation" class="mb-2 block font-semibold">تأكيد كلمة المرور المؤقتة</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required class="h-12 w-full rounded-lg border border-border px-4"></div>
        <div class="flex justify-end gap-3 border-t border-border pt-5"><a href="{{ route('admin.teachers.index') }}" class="rounded-lg border border-border px-5 py-3 font-semibold">إلغاء</a><button type="submit" class="rounded-lg bg-primary px-6 py-3 font-semibold text-white hover:bg-primary-hover">إنشاء الحساب</button></div>
    </form>
</section>
@endsection
