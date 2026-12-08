@extends('layouts.app')
@section('title', 'الاختبار')
@section('content')
<section id="exam" class="mx-auto max-w-4xl px-4 py-8 sm:px-6" data-state="{{ json_encode($state, JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_TAG|JSON_HEX_QUOT) }}" data-state-url="{{ route('student.state') }}" data-answer-url="{{ route('student.answer') }}" data-nav-url="{{ route('student.navigate') }}" data-submit-url="{{ route('student.submit') }}">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border bg-white px-5 py-4 shadow-sm">
        <div><p class="text-xs text-muted">المشارك</p><p id="student-name" class="font-bold" dir="auto"></p></div>
        <div class="min-w-36 rounded-lg bg-primary px-4 py-2 text-center text-white"><p class="text-xs text-white/75">الوقت المتبقي</p><p id="timer" class="font-mono text-2xl font-semibold tabular-nums" dir="ltr">--:--</p></div>
    </div>
    <p id="notice" class="mb-4 hidden rounded-lg bg-warning-soft px-4 py-3 text-sm leading-7 text-warning" role="status" aria-live="polite"></p>
    <div id="receipt" class="hidden rounded-2xl border border-border bg-white p-10 text-center shadow-sm"><div class="mx-auto mb-4 grid size-14 place-items-center rounded-full bg-success-soft text-2xl text-success" aria-hidden="true">✓</div><h1 class="text-2xl font-bold text-primary">تم استلام إجاباتك بنجاح</h1><p class="mt-3 text-muted">شكراً لك. يمكنك إغلاق هذه الصفحة.</p></div>
    <div id="waiting" class="hidden rounded-2xl border border-warning/30 bg-warning-soft p-7 text-center leading-8 text-warning" role="status">انتهى الوقت المسموح. يرجى التواصل مع المعلم لاستكمال الأسئلة غير المجابة.</div>
    <div id="exam-body" class="rounded-2xl border border-border bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6 flex items-center justify-between gap-3"><div><p class="text-sm text-muted">السؤال</p><p id="question-count" class="text-xl font-bold text-primary" dir="ltr"></p></div><span id="save-state" class="rounded-full bg-page px-3 py-1.5 text-xs text-muted" role="status" aria-live="polite">تم الحفظ</span></div>
        <div id="question-content" class="min-h-32 text-lg leading-9"></div>
        <div id="answers" class="mt-7 grid grid-cols-2 gap-3">
            <button data-answer="yes" class="min-h-14 rounded-xl border-2 border-border text-lg font-bold transition hover:border-success hover:bg-success-soft">نعم</button>
            <button data-answer="no" class="min-h-14 rounded-xl border-2 border-border text-lg font-bold transition hover:border-danger hover:bg-danger-soft">لا</button>
        </div>
        <div class="mt-8 flex items-center justify-between border-t border-border pt-5">
            <button id="previous" class="min-h-11 rounded-lg border border-border px-5 font-semibold disabled:cursor-not-allowed disabled:opacity-40">السابق <span aria-hidden="true">→</span></button>
            <button id="next" class="min-h-11 rounded-lg bg-primary px-5 font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40"><span aria-hidden="true">←</span> التالي</button>
        </div>
    </div>
    <nav id="navigator" class="mt-5 flex gap-2 overflow-x-auto rounded-xl border border-border bg-white p-3" aria-label="التنقل بين الأسئلة"></nav>
    <div class="mt-5 flex justify-center"><button id="submit" class="hidden min-h-12 rounded-lg bg-success px-8 font-bold text-white hover:brightness-95">إرسال الإجابات</button></div>
</section>
@endsection
@push('scripts')@vite('resources/js/student-exam.js')@endpush
