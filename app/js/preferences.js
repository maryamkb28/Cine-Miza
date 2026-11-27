document.addEventListener('DOMContentLoaded', function() {
    // On cible UNIQUEMENT le formulaire qui a la classe "preferences-form"
    const form = document.querySelector('.preferences-form');

    // Si on n'est pas sur la page des préférences, on ne fait rien
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const checked = document.querySelectorAll('input[name="genres[]"]:checked');
        if (checked.length === 0) {
            e.preventDefault(); // Bloque l'envoi
            alert('Veuillez sélectionner au moins un genre.');
        }
    });
});

// Fonction utilitaire pour l'enregistrement en AJAX (si vous l'utilisez plus tard)
function savePreferences() {
    const checkboxes = document.querySelectorAll('input[name="genres[]"]:checked');

    // Si aucune case n'est cochée, on arrête tout
    if (checkboxes.length === 0) {
        alert('Veuillez sélectionner au moins un genre.');
        return;
    }

    const genres = Array.from(checkboxes).map(cb => cb.value);

    fetch('/cinemiza/api/preferences.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        // On envoie les données au format attendu par PHP ($_POST['genres'])
        body: 'genres[]=' + genres.join('&genres[]=')
    })
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
            } else {
                return response.json();
            }
        })
        .then(data => {
            if (data && data.success) {
                alert('✅ Préférences enregistrées !');
                window.location.reload();
            }
        })
        .catch(error => console.error('Erreur:', error));
}