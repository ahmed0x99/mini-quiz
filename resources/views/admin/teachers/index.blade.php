@extends('layouts.app')
@section('title', 'حسابات المعلمين')
@section('content')
<section class="mx-auto max-w-6xl px-5 py-10">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div><a href="{{ route('admin.dashboard') }}" class="text-sm text-muted hover:underline">لوحة المشرف</a><h1 class="mt-2 text-3xl font-bold text-primary">حسابات المعلمين</h1><p class="mt-2 text-muted">إضافة المعلمين وإدارة حالة حساباتهم.</p></div>
        <a href="{{ route('admin.teachers.create') }}" class="rounded-lg bg-primary px-5 py-3 font-semibold text-white hover:bg-primary-hover">إضافة معلم</a>
    </div>
    @if(session('status'))<p class="mb-4 rounded-lg bg-success-soft px-4 py-3 text-success" role="status">{{ session('status') }}</p>@endif
    <div class="overflow-hidden rounded-xl border border-border bg-white">
        <table class="w-full"><thead class="bg-page text-sm text-muted"><tr><th class="px-5 py-4 text-start">اسم المعلم</th><th class="px-5 py-4 text-start">اسم المستخدم</th><th class="px-5 py-4 text-start">الحالة</th><th class="px-5 py-4 text-start">تاريخ الإنشاء</th><th class="px-5 py-4"></th></tr></thead><tbody>
            @forelse($teachers as $teacher)
                <tr class="border-t border-border"><td class="px-5 py-4">{{ $teacher->name }}</td><td class="px-5 py-4 font-mono" dir="ltr">{{ $teacher->username }}</td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ $teacher->is_active ? 'bg-success-soft text-success' : 'bg-page text-muted' }}">{{ $teacher->is_active ? 'نشط' : 'معطّل' }}</span></td><td class="px-5 py-4 text-sm text-muted" dir="ltr">{{ $teacher->created_at?->format('Y-m-d') }}</td><td class="px-5 py-4"><form method="post" action="{{ route('admin.teachers.status', $teacher) }}" onsubmit="return confirm('{{ $teacher->is_active ? 'تعطيل' : 'تفعيل' }} حساب هذا المعلم؟')">@csrf @method('PATCH')<button class="font-semibold {{ $teacher->is_active ? 'text-danger' : 'text-success' }}">{{ $teacher->is_active ? 'تعطيل' : 'تفعيل' }}</button></form></td></tr>
            @empty
                <tr><td colspan="5" class="px-5 py-12 text-center text-muted">لا توجد حسابات معلمين بعد. أضف أول معلم للبدء.</td></tr>
            @endforelse
        </tbody></table>
    </div>
</section>
@endsection
