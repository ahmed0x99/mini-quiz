@extends('layouts.app')
@section('title', 'إعدادات الاختبار')
@section('content')
<section class="mx-auto max-w-3xl px-5 py-10"><a href="{{ route('admin.dashboard') }}" class="text-sm text-muted hover:underline">لوحة المشرف</a><h1 class="mb-7 mt-3 text-3xl font-bold text-primary">إعدادات الاختبار</h1>
    @if(session('status'))<p class="mb-4 rounded-lg bg-success-soft px-4 py-3 text-success" role="status">{{ session('status') }}</p>@endif
    <form method="post" action="{{ route('admin.settings.update') }}" class="space-y-6 rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8">@csrf @method('PUT')
        <div><label for="duration_minutes" class="mb-2 block font-semibold">مدة الاختبار الأصلية بالدقائق</label><input id="duration_minutes" name="duration_minutes" type="number" min="1" max="480" value="{{ old('duration_minutes', $settings?->duration_minutes ?? 5) }}" class="h-12 w-full rounded-lg border border-border px-3" required><p class="mt-2 text-xs text-muted">تُطبق المدة على المحاولات الجديدة فقط.</p>@error('duration_minutes')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror</div>
        <label class="flex items-center gap-3 rounded-lg bg-page p-4"><input type="checkbox" name="is_enabled" value="1" @checked(old('is_enabled', $settings?->is_enabled ?? true)) class="size-5 accent-primary"><span><span class="block font-semibold">الاختبار متاح</span><span class="text-sm text-muted">عند الإيقاف لن تبدأ محاولات جديدة.</span></span></label>
        <div class="rounded-lg border border-border p-4 text-sm leading-7 text-muted">سياسة التمديد ثابتة: تمديدان تلقائيان، دقيقتان لكل تمديد. لا يمكن تغييرها من الإعدادات.</div>
        <div class="flex justify-end"><button class="rounded-lg bg-primary px-6 py-3 font-semibold text-white hover:bg-primary-hover">حفظ الإعدادات</button></div>
    </form>
</section>
@endsection
