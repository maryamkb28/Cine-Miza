<div class="container">
    <h1 class="page-title">🎯 Quiz de préférences</h1>
    <p class="qz-intro">Quelques questions rapides pour cerner tes goûts et te proposer des films faits pour toi.</p>

    <form method="POST" action="/cinemiza/api/preferences.php" class="qz-card" id="quizForm">

        <!-- Barre de progression -->
        <div class="qz-progress">
            <div class="qz-progress-text">
                <span id="qzStepLabel">Question 1 sur 4</span>
                <span id="qzPercent">25%</span>
            </div>
            <div class="qz-progress-bar"><div class="qz-progress-fill" id="qzFill"></div></div>
        </div>

        <!-- Question 1 -->
        <section class="qz-step active" data-step="1">
            <h3>Quel type d'ambiance préfères-tu ?</h3>
            <div class="qz-options">
                <label class="qz-option">
                    <input type="radio" name="ambiance" value="Action">
                    <span><em>💥</em> Plein d'action et de rebondissements</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="ambiance" value="Drame">
                    <span><em>🎭</em> Émouvant et profond</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="ambiance" value="Comédie">
                    <span><em>😂</em> Léger et drôle</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="ambiance" value="Thriller">
                    <span><em>🔪</em> Intense et plein de suspense</span>
                </label>
            </div>
        </section>

        <!-- Question 2 -->
        <section class="qz-step" data-step="2">
            <h3>Quelle époque t'attire le plus ?</h3>
            <div class="qz-options">
                <label class="qz-option">
                    <input type="radio" name="epoque" value="Science-Fiction">
                    <span><em>🚀</em> Le futur (Science-Fiction)</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="epoque" value="Histoire">
                    <span><em>📜</em> Le passé (Historique)</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="epoque" value="Fantastique">
                    <span><em>🧙</em> Un monde imaginaire (Fantastique)</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="epoque" value="Western">
                    <span><em>🤠</em> Les grands espaces (Western)</span>
                </label>
            </div>
        </section>

        <!-- Question 3 -->
        <section class="qz-step" data-step="3">
            <h3>Avec qui regardes-tu ton film ?</h3>
            <div class="qz-options">
                <label class="qz-option">
                    <input type="radio" name="compagnie" value="Mystère">
                    <span><em>🍿</em> Seul(e), pour me plonger dedans</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="compagnie" value="Romance">
                    <span><em>💖</em> En couple</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="compagnie" value="Animation">
                    <span><em>🎨</em> En famille</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="compagnie" value="Horreur">
                    <span><em>👻</em> Entre amis, pour se faire peur</span>
                </label>
            </div>
        </section>

        <!-- Question 4 -->
        <section class="qz-step" data-step="4">
            <h3>Quel film te marque le plus ?</h3>
            <div class="qz-options">
                <label class="qz-option">
                    <input type="radio" name="style" value="Crime">
                    <span><em>🕵️</em> Une enquête qui tient en haleine</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="style" value="Aventure">
                    <span><em>🧭</em> Un grand voyage plein d'aventures</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="style" value="Musique">
                    <span><em>🎵</em> Une histoire portée par la musique</span>
                </label>
                <label class="qz-option">
                    <input type="radio" name="style" value="Documentaire">
                    <span><em>🎥</em> Une histoire vraie qui fait réfléchir</span>
                </label>
            </div>
        </section>

        <!-- Récapitulatif -->
        <section class="qz-step" data-step="5">
            <h3>🎉 Voici ton profil de goûts</h3>
            <p class="qz-summary-text">Nous allons utiliser ces genres pour te recommander des films :</p>
            <div class="qz-summary" id="qzSummary"></div>
        </section>

        <!-- Navigation -->
        <div class="qz-nav">
            <button type="button" class="qz-btn qz-btn-back" id="qzBack">← Précédent</button>
            <button type="button" class="qz-btn qz-btn-next" id="qzNext" disabled>Suivant →</button>
            <button type="submit" class="qz-btn qz-btn-submit" id="qzSubmit">✨ Voir mes recommandations</button>
        </div>
    </form>
</div>

<script>
(function () {
    const steps   = Array.from(document.querySelectorAll('.qz-step'));
    const total   = steps.length - 1;          // la dernière "étape" est le récapitulatif
    let current   = 0;

    const nextBtn   = document.getElementById('qzNext');
    const backBtn   = document.getElementById('qzBack');
    const submitBtn = document.getElementById('qzSubmit');
    const fill      = document.getElementById('qzFill');
    const label     = document.getElementById('qzStepLabel');
    const percent   = document.getElementById('qzPercent');
    const summary   = document.getElementById('qzSummary');

    function isAnswered(step) {
        return !!step.querySelector('input[type="radio"]:checked');
    }

       function buildSummary() {
           const genres = [...new Set(
               Array.from(document.querySelectorAll('input[type="radio"]:checked')).map(i => i.value)
           )];

           // Affichage des tags
           summary.innerHTML = genres.map(g => '<span class="genre-tag">' + g + '</span>').join('');

           // Cases cachées et cochées, au format attendu par la validation existante
           const form = document.getElementById('quizForm');
           form.querySelectorAll('.qz-genre-input').forEach(el => el.remove());

           genres.forEach(g => {
               const cb = document.createElement('input');
               cb.type    = 'checkbox';
               cb.name    = 'genres[]';
               cb.value   = g;
               cb.checked = true;
               cb.className = 'qz-genre-input';
               cb.style.display = 'none';
               form.appendChild(cb);
           });
       }

    function render() {
        steps.forEach((s, i) => s.classList.toggle('active', i === current));

        const onSummary = current === total;
        const shown = Math.min(current + 1, total);
        const pct = onSummary ? 100 : Math.round((current / total) * 100) + Math.round(100 / total / 4) ;

        label.textContent   = onSummary ? 'Terminé !' : 'Question ' + shown + ' sur ' + total;
        fill.style.width    = (onSummary ? 100 : Math.round(((current + 1) / total) * 100)) + '%';
        percent.textContent = (onSummary ? 100 : Math.round(((current + 1) / total) * 100)) + '%';

        backBtn.style.visibility = current === 0 ? 'hidden' : 'visible';
        nextBtn.style.display    = onSummary ? 'none' : 'inline-block';
        submitBtn.style.display  = onSummary ? 'inline-block' : 'none';
        nextBtn.disabled = !onSummary && !isAnswered(steps[current]);

        if (onSummary) buildSummary();
    }

    nextBtn.addEventListener('click', () => {
        if (current < total && isAnswered(steps[current])) { current++; render(); }
    });
    backBtn.addEventListener('click', () => {
        if (current > 0) { current--; render(); }
    });

    // Activer "Suivant" dès qu'une réponse est choisie
    document.querySelectorAll('input[type="radio"]').forEach(r => {
        r.addEventListener('change', () => { nextBtn.disabled = false; });
    });

    render();
})();
</script>