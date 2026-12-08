@extends('layouts.app')
@section('title', 'لوحة المعلم')
@section('content')
<section class="mx-auto max-w-6xl px-5 py-10"><div class="mb-8"><p class="text-sm font-semibold text-accent">المتابعة</p><h1 class="mt-2 text-3xl font-bold text-primary">لوحة المعلم</h1><p class="mt-2 text-muted">المحاولات الأخيرة وحالات الاختبار.</p></div>
    <div class="overflow-hidden rounded-xl border border-border bg-white"><table class="w-full text-start"><thead class="bg-page text-sm text-muted"><tr><th class="px-5 py-4 text-start">الاسم</th><th class="px-5 py-4 text-start">الحالة</th><th class="px-5 py-4 text-start">تاريخ الإرسال</th></tr></thead><tbody>@forelse($attempts as $attempt)<tr class="border-t border-border"><td class="px-5 py-4" dir="auto">{{ $attempt->student_name }}</td><td class="px-5 py-4">{{ ['in_progress'=>'قيد الاختبار','awaiting_teacher'=>'بانتظار تدخل المعلم','teacher_reopened'=>'استكمال بإشراف المعلم','completed'=>'مكتملة'][$attempt->status->value] ?? $attempt->status->value }}</td><td class="px-5 py-4" dir="ltr">{{ $attempt->submitted_at?->format('Y-m-d H:i') ?? '—' }}</td></tr>@empty<tr><td colspan="3" class="px-5 py-12 text-center text-muted">لا توجد محاولات حتى الآن.</td></tr>@endforelse</tbody></table></div>
    <p class="mt-5 text-sm text-muted">تفاصيل المحاولات وإجراءات الاستعادة ستضاف في مرحلة لوحة المعلم.</p>
</section>
@endsection
