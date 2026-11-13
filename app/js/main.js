// Ajouter un film aux favoris via l'API
function addToFavorites(movieId) {
    fetch('api/favorites.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `movie_id=${movieId}&action=add`
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('❤️ Film ajouté aux favoris !');
            } else {
                alert('❌ ' + (data.error || 'Erreur'));
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// Retirer un film des favoris
function removeFromFavorites(movieId) {
    fetch('api/favorites.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `movie_id=${movieId}&action=remove`
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Film retiré des favoris.');
                location.reload();
            }
        });
}