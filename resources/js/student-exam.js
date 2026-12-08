const root = document.querySelector('#exam');

if (root) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const urls = {
        state: root.dataset.stateUrl,
        answer: root.dataset.answerUrl,
        navigate: root.dataset.navUrl,
        submit: root.dataset.submitUrl,
    };
    let state = JSON.parse(root.dataset.state);
    let expiresIn = Math.max(0, Math.floor((Date.parse(state.expiresAt) - Date.parse(state.serverNow)) / 1000));
    let lastExtensionCount = state.extensionCount;
    let busy = false;

    const $ = (selector) => root.querySelector(selector);
    const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
    })[character]);

    async function request(url, method = 'GET', payload = null) {
        const response = await fetch(url, {
            method,
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, ...(payload ? { 'Content-Type': 'application/json' } : {}) },
            body: payload ? JSON.stringify(payload) : undefined,
            credentials: 'same-origin',
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(Object.values(data.errors ?? {}).flat()[0] ?? data.message ?? 'تعذر تنفيذ الطلب. تحقق من اتصالك ثم حاول مجدداً.');
        return data;
    }

    function render() {
        $('#student-name').textContent = state.studentName;
        const completed = state.status === 'completed';
        const waiting = state.status === 'awaiting_teacher';
        $('#receipt').classList.toggle('hidden', !completed);
        $('#waiting').classList.toggle('hidden', !waiting);
        $('#exam-body').classList.toggle('hidden', completed || waiting);
        $('#navigator').classList.toggle('hidden', completed || waiting);
        $('#submit').classList.toggle('hidden', completed || waiting || !state.allAnswered);

        const notice = $('#notice');
        if (waiting) {
            notice.classList.add('hidden');
        } else if (state.extensionCount > 0 && state.status === 'in_progress') {
            notice.textContent = `تم تمديد وقت الاختبار. التمديد ${state.extensionCount} من 2.`;
            notice.classList.remove('hidden');
        } else {
            notice.classList.add('hidden');
        }

        if (completed || waiting || !state.questions.length) return;
        const question = state.questions[state.currentIndex];
        $('#question-count').textContent = `${state.currentIndex + 1} / ${state.questions.length}`;
        const content = $('#question-content');
        content.replaceChildren();
        if (question.text) {
            const text = document.createElement('p');
            text.className = 'whitespace-pre-line';
            text.textContent = question.text;
            content.append(text);
        }
        for (const media of question.media ?? []) {
            const element = document.createElement(media.type === 'image' ? 'img' : media.type === 'audio' ? 'audio' : 'video');
            element.src = media.url;
            element.controls = media.type !== 'image';
            element.alt = media.type === 'image' ? media.name : '';
            element.className = 'my-4 max-h-[28rem] max-w-full rounded-lg object-contain';
            if (media.type !== 'image') element.preload = 'metadata';
            content.append(element);
        }
        $('#save-state').textContent = question.answer ? 'تم الحفظ' : 'بانتظار الإجابة';

        root.querySelectorAll('[data-answer]').forEach((button) => {
            const selected = button.dataset.answer === question.answer;
            button.className = `min-h-14 rounded-xl border-2 text-lg font-bold transition ${selected ? (question.answer === 'yes' ? 'border-success bg-success-soft text-success' : 'border-danger bg-danger-soft text-danger') : 'border-border hover:border-primary'}`;
            button.disabled = busy;
            button.setAttribute('aria-pressed', String(selected));
        });
        $('#previous').disabled = state.currentIndex === 0 || busy;
        $('#next').disabled = state.currentIndex === state.questions.length - 1 || busy;

        const nav = $('#navigator');
        nav.replaceChildren();
        state.questions.forEach((item, index) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = item.answer ? `✓ ${index + 1}` : String(index + 1);
            button.setAttribute('aria-label', `السؤال ${index + 1}${item.answer ? '، تمت الإجابة' : '، غير مجاب'}`);
            button.setAttribute('aria-current', index === state.currentIndex ? 'step' : 'false');
            button.className = `grid size-11 shrink-0 place-items-center rounded-lg border text-sm font-semibold ${item.answer ? 'border-success bg-success-soft text-success' : 'border-border text-muted'} ${index === state.currentIndex ? 'ring-2 ring-primary ring-offset-1' : ''}`;
            button.disabled = busy;
            button.addEventListener('click', () => navigate(index));
            nav.append(button);
        });
    }

    async function navigate(index) {
        if (busy) return;
        try {
            busy = true;
            render();
            state = await request(urls.navigate, 'POST', { index });
        } catch (error) {
            window.alert(error.message);
        } finally {
            busy = false;
            render();
        }
    }

    root.querySelectorAll('[data-answer]').forEach((button) => button.addEventListener('click', async () => {
        if (busy) return;
        const question = state.questions[state.currentIndex];
        try {
            busy = true;
            $('#save-state').textContent = 'جارٍ الحفظ…';
            root.querySelectorAll('[data-answer]').forEach((choice) => { choice.disabled = true; });
            state = await request(urls.answer, 'PUT', { question_id: question.id, answer: button.dataset.answer });
        } catch (error) {
            $('#save-state').textContent = 'تعذر الحفظ';
            window.alert(`${error.message} لم تُسجل هذه الإجابة.`);
        } finally {
            busy = false;
            render();
        }
    }));

    $('#previous').addEventListener('click', () => navigate(state.currentIndex - 1));
    $('#next').addEventListener('click', () => navigate(state.currentIndex + 1));
    $('#submit').addEventListener('click', async () => {
        if (!state.allAnswered || busy || !window.confirm('هل أنت متأكد من إرسال إجاباتك؟ لن تتمكن من تعديلها بعد الإرسال.')) return;
        try {
            busy = true;
            state = { ...state, status: 'completed' };
            const result = await request(urls.submit, 'POST');
            $('#receipt').querySelector('p').textContent = result.message;
        } catch (error) {
            state.status = 'in_progress';
            window.alert(error.message);
        } finally {
            busy = false;
            render();
        }
    });

    function renderTimer() {
        const minutes = Math.floor(expiresIn / 60).toString().padStart(2, '0');
        const seconds = (expiresIn % 60).toString().padStart(2, '0');
        const timer = $('#timer');
        timer.textContent = `${minutes}:${seconds}`;
        timer.parentElement.classList.toggle('bg-warning', expiresIn <= 60 && expiresIn > 0);
        timer.parentElement.classList.toggle('bg-primary', expiresIn > 60);
        if (expiresIn > 0) expiresIn--;
    }

    async function refresh() {
        try {
            const next = await request(urls.state);
            if (next.extensionCount > lastExtensionCount) {
                window.alert('تم تمديد وقت الاختبار لمدة دقيقتين إضافيتين.');
                lastExtensionCount = next.extensionCount;
            }
            state = next;
            expiresIn = Math.max(0, Math.floor((Date.parse(state.expiresAt) - Date.parse(state.serverNow)) / 1000));
            render();
        } catch { /* The next student action will show a retry message. */ }
    }

    render();
    renderTimer();
    window.setInterval(renderTimer, 1000);
    window.setInterval(refresh, 15000);
}
