@extends('layouts.app')

@section('content')
<div class="container py-4" dir="rtl" style="max-width: 750px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">🤖 مساعد رَصد الذكي</h5>
            <small>إجابات فورية من بيانات النظام</small>
        </div>

        <div class="card-body" id="chat-box" style="height: 380px; overflow-y: auto; background: #f8f9fa;">
            <div class="mb-3 p-3 bg-white rounded shadow-sm">
                <strong>المساعد:</strong><br>
                أهلاً بك! اسألني عن عدد المنتجات، أرخص أو أغلى سلعة، حالة البلاغات، أو اكتب اسم منتج لمعرفة سعره.
            </div>
        </div>

        <div class="card-footer bg-white">
            <form id="assistant-form" class="d-flex gap-2">
                @csrf
                <input type="text" id="question-input" class="form-control" placeholder="اكتب سؤالك هنا..." required>
                <button type="submit" class="btn btn-primary px-4">إرسال</button>
            </form>
        </div>
    </div>
</div>

<script>
function appendMessage(sender, text, isUser = false) {
    const chatBox = document.getElementById('chat-box');
    const wrapper = document.createElement('div');
    wrapper.className = isUser
        ? 'mb-3 p-3 bg-primary text-white rounded text-end'
        : 'mb-3 p-3 bg-white rounded shadow-sm';

    const title = document.createElement('strong');
    title.textContent = sender + ':';
    wrapper.appendChild(title);
    wrapper.appendChild(document.createElement('br'));

    if (isUser) {
        const body = document.createElement('span');
        body.textContent = text;
        wrapper.appendChild(body);
    } else {
        const lines = text.split('\n');
        lines.forEach((line, idx) => {
            if (idx > 0) wrapper.appendChild(document.createElement('br'));
            const parts = line.split(/(\*\*.*?\*\*)/g);
            parts.forEach(part => {
                if (part.startsWith('**') && part.endsWith('**')) {
                    const strong = document.createElement('strong');
                    strong.textContent = part.slice(2, -2);
                    wrapper.appendChild(strong);
                } else if (part.length > 0) {
                    wrapper.appendChild(document.createTextNode(part));
                }
            });
        });
    }

    chatBox.appendChild(wrapper);
    chatBox.scrollTop = chatBox.scrollHeight;
}

document.getElementById('assistant-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const input = document.getElementById('question-input');
    const question = input.value.trim();
    if (!question) return;

    appendMessage('أنت', question, true);
    input.value = '';

    try {
        const res = await fetch("{{ route('assistant.ask') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ question })
        });

        const data = await res.json();
        appendMessage('المساعد', data.reply || 'حدث خطأ، حاول مرة أخرى.', false);
    } catch (err) {
        appendMessage('المساعد', 'تعذر الاتصال بالمساعد حالياً.', false);
    }
});
</script>
@endsection