<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Study Analyzer</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; background: #f8fafc; color: #0f172a; }
        textarea { width: 100%; min-height: 120px; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        button { margin-top: 0.75rem; padding: 0.65rem 1.25rem; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        button:disabled { background: #94a3b8; }
        .card { margin-top: 1.5rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.25rem; display: none; }
        .badge { display: inline-block; padding: 0.2rem 0.65rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #dbeafe; color: #1d4ed8; margin-bottom: 0.5rem; }
        .error { margin-top: 1rem; color: #b91c1c; background: #fee2e2; padding: 0.75rem; border-radius: 6px; display: none; }
    </style>
</head>
<body>
    <h2>AI Study Analyzer</h2>
    <p>Tempel materi kuliah untuk dianalisis menjadi data terstruktur.</p>

    <form id="analyze-form">
        <textarea id="material" placeholder="Contoh: Object-Oriented Programming (OOP) adalah paradigma pemrograman yang berfokus pada class dan object..." required></textarea>
        <button type="submit" id="submit-btn">Analisis Materi</button>
    </form>

    <div id="error-box" class="error"></div>

    <div id="result-card" class="card">
        <span id="difficulty" class="badge"></span>
        <h3 id="topic" style="margin: 0.25rem 0 0.75rem;"></h3>
        <p id="summary" style="line-height: 1.5;"></p>
        <h4>Poin Penting:</h4>
        <ul id="key-points"></ul>
    </div>

    <script>
        const form = document.getElementById('analyze-form');
        const btn = document.getElementById('submit-btn');
        const card = document.getElementById('result-card');
        const errorBox = document.getElementById('error-box');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const material = document.getElementById('material').value.trim();
            if (!material) return;

            btn.disabled = true;
            btn.textContent = 'Menganalisis...';
            card.style.display = 'none';
            errorBox.style.display = 'none';

            try {
                const res = await fetch('/analyze', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ material }),
                });

                const data = await res.json();

                if (!res.ok) {
                    errorBox.textContent = data.message || 'Maaf, AI sedang tidak dapat digunakan.';
                    errorBox.style.display = 'block';
                } else {
                    document.getElementById('topic').textContent = data.topic;
                    document.getElementById('difficulty').textContent = data.difficulty;
                    document.getElementById('summary').textContent = data.summary;

                    const ul = document.getElementById('key-points');
                    ul.innerHTML = '';
                    (data.key_points || []).forEach((point) => {
                        const li = document.createElement('li');
                        li.textContent = point;
                        ul.appendChild(li);
                    });

                    card.style.display = 'block';
                }
            } catch (err) {
                errorBox.textContent = 'Maaf, AI sedang tidak dapat digunakan.';
                errorBox.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Analisis Materi';
            }
        });
    </script>
</body>
</html>