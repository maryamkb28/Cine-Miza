document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    if (form) {
        form.addEventListener('submit', function(e) {
            const checked = document.querySelectorAll('input[name="genres[]"]:checked');
            if (checked.length === 0) {
                e.preventDefault();
                alert('Veuillez sélectionner au moins un genre.');
            }
        });
    }
});

// Mise à jour du profil en AJAX
function savePreferences() {
    const checkboxes = document.querySelectorAll('input[name="genres[]"]:checked');
    const genres = Array.from(checkboxes).map(cb => cb.value);

    fetch('api/preferences.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ genres: genres })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Préférences enregistrées !');
            }
        });
}