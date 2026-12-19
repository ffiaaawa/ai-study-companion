<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Study Companion</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 700px; margin: 2rem auto; padding: 0 1rem; background: #f8fafc; }
        #chat-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem; height: 420px; overflow-y: auto; margin-bottom: 1rem; }
        .msg { margin-bottom: 0.75rem; padding: 0.6rem 0.9rem; border-radius: 8px; white-space: pre-wrap; }
        .user { background: #dbeafe; margin-left: 20%; text-align: right; }
        .ai { background: #f1f5f9; margin-right: 10%; }
        form { display: flex; gap: 0.5rem; }
        input { flex: 1; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 6px; }
        button { padding: 0.6rem 1.2rem; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        button:disabled { background: #94a3b8; }
    </style>
</head>
<body>
    <h2>AI Study Companion</h2>
    <div id="chat-box"></div>

    <form id="chat-form">
        <input type="text" id="prompt" placeholder="Tanyakan materi belajar..." required>
        <button type="submit" id="send-btn">Kirim</button>
    </form>

    <script>
        const form = document.getElementById('chat-form');
        const input = document.getElementById('prompt');
        const chatBox = document.getElementById('chat-box');
        const sendBtn = document.getElementById('send-btn');
        let conversationId = null;

        function addMessage(text, role) {
            const div = document.createElement('div');
            div.className = `msg ${role}`;
            div.textContent = text;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const prompt = input.value.trim();
            if (!prompt) return;

            addMessage(prompt, 'user');
            input.value = '';
            sendBtn.disabled = true;

            try {
                const res = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ prompt, conversation_id: conversationId }),
                });

                const data = await res.json();

                if (!res.ok) {
                    addMessage('Error: ' + (data.error || data.message || 'Maaf, AI sedang tidak dapat digunakan.'), 'ai');
                } else {
                    if (data.conversation_id) conversationId = data.conversation_id;
                    addMessage(data.response || data.reply || JSON.stringify(data), 'ai');
                }
            } catch (err) {
                addMessage('Error: Maaf, AI sedang tidak dapat digunakan.', 'ai');
            } finally {
                sendBtn.disabled = false;
                input.focus();
            }
        });
    </script>
</body>
</html>