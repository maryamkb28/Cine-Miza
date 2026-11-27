<link rel="stylesheet" href="/cinemiza/app/css/assistant.css?v=<?= time() ?>">

<div class="container assistant-page">

    <div class="ai-hero">
        <h1 class="page-title">🤖 Assistant CinéMiza</h1>
        <p>Plus besoin de filtres : décris le film dont tu as envie, avec tes mots.</p>
    </div>

    <form id="aiForm" class="ai-form">
        <textarea id="aiInput" rows="2" maxlength="300" required
                  placeholder="Ex : Je veux un film triste avec des voyages dans le temps…"></textarea>
        <button type="submit" id="aiBtn" class="ai-btn">✨ Trouver mon film</button>
    </form>

    <div class="ai-examples">
        <span>Essaie :</span>
        <button type="button" class="ai-example">Un film triste avec des voyages dans le temps</button>
        <button type="button" class="ai-example">Un film drôle à regarder en famille</button>
        <button type="button" class="ai-example">Un thriller psychologique qui me garde en haleine</button>
        <button type="button" class="ai-example">Une histoire d'amour dans les années 90</button>
    </div>

    <div id="aiStatus" class="ai-status" hidden></div>
    <div id="aiUnderstood" class="ai-understood" hidden></div>
    <p id="aiSummary" class="ai-summary" hidden></p>
    <div id="aiResults" class="ai-results"></div>
</div>

<script>
(() => {
    const CSRF = <?= json_encode(csrfToken()) ?>;
    const IMG  = 'https://image.tmdb.org/t/p/w342';

    const form = document.getElementById('aiForm');
    const input = document.getElementById('aiInput');
    const btn = document.getElementById('aiBtn');
    const statusBox = document.getElementById('aiStatus');
    const understood = document.getElementById('aiUnderstood');
    const summary = document.getElementById('aiSummary');
    const results = document.getElementById('aiResults');

    function el(tag, cls, text) {
        const n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text !== undefined) n.textContent = text;
        return n;
    }

    function showStatus(msg, isError) {
        statusBox.textContent = msg;
        statusBox.className = 'ai-status' + (isError ? ' ai-error' : '');
        statusBox.hidden = false;
    }

    function resetOutput() {
        statusBox.hidden = true;
        understood.hidden = true;
        summary.hidden = true;
        results.replaceChildren();
    }

    function renderUnderstood(u) {
        understood.replaceChildren(el('strong', '', "J'ai compris : "));
        (u.genres || []).forEach(g => understood.append(el('span', 'u-chip u-genre', '🎭 ' + g)));
        if (u.mood) understood.append(el('span', 'u-chip u-mood', '💭 ' + u.mood));
        (u.keywords || []).slice(0, 5).forEach(k => understood.append(el('span', 'u-chip u-key', '🔎 ' + k)));
        understood.hidden = false;
    }

    function card(m) {
        const art = el('article', 'ai-card');

        const link = el('a', 'ai-poster');
        link.href = '/cinemiza/index.php?page=movie-details&id=' + encodeURIComponent(m.id);
        const img = document.createElement('img');
        img.src = IMG + m.poster;
        img.alt = m.title;
        img.loading = 'lazy';
        link.append(img);
        art.append(link);

        const body = el('div', 'ai-body');
        body.append(el('h3', '', m.title));

        const meta = el('div', 'ai-meta');
        if (m.year) meta.append(el('span', '', m.year));
        meta.append(el('span', 'ai-rate', '⭐ ' + Number(m.rating).toFixed(1)));
        body.append(meta);

        if (m.genres) body.append(el('p', 'ai-genres', m.genres));
        if (m.reason) body.append(el('p', 'ai-reason', '💡 ' + m.reason));

        const fav = el('button', 'ai-fav', '🤍 Ajouter aux favoris');
        fav.type = 'button';
        fav.addEventListener('click', async () => {
            fav.disabled = true;
            try {
                const res = await fetch('/cinemiza/api/favorites.php', {
                    method: 'POST',
                    body: new URLSearchParams({ movie_id: m.id, action: 'add', csrf: CSRF })
                });
                const d = await res.json();
                if (d.success) { fav.textContent = '❤️ Ajouté !'; fav.classList.add('done'); return; }
            } catch (e) { /* on réactive le bouton ci-dessous */ }
            fav.disabled = false;
        });
        body.append(fav);

        art.append(body);
        return art;
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const q = input.value.trim();
        if (q.length < 5) { resetOutput(); showStatus('Décris ton envie en une phrase.', true); return; }

        resetOutput();
        btn.disabled = true;
        btn.textContent = '⏳ Je réfléchis…';
        showStatus("🎬 L'assistant cherche dans la base de films…", false);

        try {
            const res = await fetch('/cinemiza/api/ai_search.php', {
                method: 'POST',
                body: new URLSearchParams({ query: q, csrf: CSRF })
            });
            const data = await res.json();

            if (!data.ok) { showStatus(data.error || 'Une erreur est survenue.', true); return; }

            statusBox.hidden = true;
            renderUnderstood(data.understood || {});
            summary.textContent = data.summary || '';
            summary.hidden = !data.summary;
            (data.movies || []).forEach(m => results.append(card(m)));
        } catch (err) {
            showStatus('Connexion impossible. Réessaie dans un instant.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = '✨ Trouver mon film';
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); }
    });

    document.querySelectorAll('.ai-example').forEach(b =>
        b.addEventListener('click', () => { input.value = b.textContent; form.requestSubmit(); })
    );
})();
</script>