@extends('layouts.app')
@section('title', $question->exists ? 'تعديل السؤال' : 'إضافة سؤال')
@section('content')
<section class="mx-auto max-w-3xl px-5 py-10"><a href="{{ route('admin.questions.index') }}" class="text-sm text-muted hover:underline">← العودة إلى بنك الأسئلة</a><h1 class="mb-7 mt-3 text-3xl font-bold text-primary">{{ $question->exists ? 'تعديل السؤال' : 'إضافة سؤال' }}</h1>
    @if($question->exists && $question->media->isNotEmpty())<div class="mb-6 rounded-2xl border border-border bg-white p-6 shadow-sm"><h2 class="mb-3 font-semibold">المرفقات الحالية</h2><div class="space-y-2">@foreach($question->media as $media)<div class="flex items-center justify-between gap-3 rounded-lg bg-page p-3 text-sm"><span class="min-w-0 truncate">{{ $media->original_name }} <span class="text-muted">· {{ $media->media_type }}</span></span><form method="post" action="{{ route('admin.questions.media.destroy', [$question, $media]) }}" onsubmit="return confirm('ستبقى نسخة المحاولات السابقة محفوظة. إزالة هذا المرفق؟')">@csrf @method('DELETE')<button type="submit" class="shrink-0 font-semibold text-danger">إزالة</button></form></div>@endforeach</div>@error('media')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror</div>@endif
    <form method="post" enctype="multipart/form-data" action="{{ $question->exists ? route('admin.questions.update', $question) : route('admin.questions.store') }}" class="space-y-6 rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8">
        @csrf @if($question->exists) @method('PUT') @endif
        <div><label for="content" class="mb-2 block font-semibold">نص السؤال <span class="font-normal text-muted">(اختياري إذا كانت المرفقات تعرض السؤال)</span></label><textarea id="content" name="content" rows="4" class="w-full rounded-lg border border-border p-3 leading-7">{{ old('content', $question->content) }}</textarea>@error('content')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-2"><div><label for="sort_order" class="mb-2 block font-semibold">الترتيب</label><input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $question->sort_order ?? 0) }}" class="h-12 w-full rounded-lg border border-border px-3" required>@error('sort_order')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror</div><label class="mt-8 flex items-center gap-3"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $question->exists ? $question->is_active : true)) class="size-5 accent-primary"><span class="font-semibold">السؤال نشط</span></label></div>
        <div><label for="admin_notes" class="mb-2 block font-semibold">ملاحظات داخلية للمشرف</label><textarea id="admin_notes" name="admin_notes" rows="2" class="w-full rounded-lg border border-border p-3">{{ old('admin_notes', $question->admin_notes) }}</textarea>@error('admin_notes')<p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@enderror</div>
        <div><label for="media" class="mb-2 block font-semibold">إضافة مرفقات <span class="font-normal text-muted">(حتى 20 ملفاً في المرة)</span></label><input id="media" name="media[]" type="file" multiple accept="image/*,audio/*,video/*" class="block w-full rounded-lg border border-border p-3"><p class="mt-2 text-xs leading-6 text-muted">صور حتى 5 MB، صوت حتى 15 MB، فيديو حتى 500 MB.</p><div id="preview" class="mt-3 grid gap-3 sm:grid-cols-2"></div>
            @error('media')<p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@enderror
            @foreach($errors->get('media.*') as $mediaErrors)@foreach($mediaErrors as $message)<p class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@endforeach @endforeach
        </div>
        <div class="flex justify-end gap-3 border-t border-border pt-5"><a href="{{ route('admin.questions.index') }}" class="rounded-lg border border-border px-5 py-3 font-semibold">إلغاء</a><button class="rounded-lg bg-primary px-6 py-3 font-semibold text-white hover:bg-primary-hover">حفظ السؤال</button></div>
    </form>
</section>
@endsection
@push('scripts')<script>
document.querySelector('#media')?.addEventListener('change', (event) => {
    const preview = document.querySelector('#preview'); preview.replaceChildren();
    for (const file of event.target.files) {
        const item = document.createElement('div'); item.className = 'rounded-lg border border-border p-3 text-sm';
        const label = document.createElement('p'); label.textContent = `${file.name} · ${(file.size / 1048576).toFixed(1)} MB`; item.append(label);
        if (file.type.startsWith('image/')) { const image = document.createElement('img'); image.src = URL.createObjectURL(file); image.alt = file.name; image.className = 'mt-2 max-h-40 rounded object-contain'; item.append(image); }
        else if (file.type.startsWith('audio/') || file.type.startsWith('video/')) { const player = document.createElement(file.type.startsWith('audio/') ? 'audio' : 'video'); player.src = URL.createObjectURL(file); player.controls = true; player.className = 'mt-2 max-h-40 max-w-full'; item.append(player); }
        preview.append(item);
    }
});
</script>@endpush
