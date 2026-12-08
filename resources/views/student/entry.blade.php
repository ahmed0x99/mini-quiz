@extends('layouts.app')
@section('title', 'بدء الاختبار')
@section('content')
<section class="mx-auto flex min-h-[75vh] max-w-6xl items-center justify-center px-5 py-12">
    <div class="w-full max-w-xl rounded-2xl border border-border bg-white p-7 shadow-sm sm:p-10">
        <div class="mb-7 inline-flex items-center gap-2 rounded-full bg-warning-soft px-3 py-1.5 text-xs font-semibold text-warning"><span aria-hidden="true">●</span> اختبار تقييم موحّد</div>
        <h1 class="mb-3 text-3xl font-bold leading-relaxed text-primary">أهلاً بك</h1>
        <p class="mb-8 leading-8 text-muted">أدخل اسمك للبدء أو لمتابعة محاولتك السابقة. أجب عن الأسئلة بالتسلسل، ويمكنك العودة إلى إجاباتك قبل الإرسال.</p>
        <div class="mb-6 rounded-xl border border-border bg-page p-4 text-sm leading-7 text-muted">
            <p class="font-semibold text-ink">قبل أن تبدأ</p>
            <ul class="mt-2 list-inside list-disc space-y-1"><li>الاختبار يحتوي على إجابات «نعم» و«لا» فقط.</li><li>يبدأ الوقت عند بدء المحاولة ويستمر عند إغلاق الصفحة.</li><li>استخدم اسمك الكامل نفسه عند العودة لمتابعة الاختبار.</li></ul>
        </div>
        <form method="post" action="{{ route('student.start') }}" class="space-y-4">
            @csrf
            <label for="student_name" class="block text-sm font-semibold">الاسم الكامل</label>
            <input id="student_name" name="student_name" value="{{ old('student_name') }}" required minlength="2" maxlength="120" autocomplete="name" class="h-12 w-full rounded-lg border border-border px-4 text-base" placeholder="اكتب اسمك هنا">
            @error('student_name')<p class="text-sm text-danger" role="alert">{{ $message }}</p>@enderror
            <button class="h-12 w-full rounded-lg bg-primary px-6 font-bold text-white transition hover:bg-primary-hover">بدء الاختبار أو المتابعة <span aria-hidden="true">←</span></button>
        </form>
        <p class="mt-5 text-xs leading-6 text-muted">يُستخدم الاسم للتعرّف على المحاولة. قد لا يمكن التمييز بين شخصين لهما الاسم نفسه.</p>
    </div>
</section>
@endsection
