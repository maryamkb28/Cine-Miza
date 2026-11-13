from tmdb_client import TMDBClient
from db import get_connection

def import_movies(pages=5):
    client = TMDBClient()
    conn = get_connection()
    cursor = conn.cursor()

    # Mapping des genres
    genres_map = {g['id']: g['name'] for g in client.get_genres()}

    count = 0
    for page in range(1, pages + 1):
        movies = client.get_popular_movies(page)
        for m in movies:
            # Récupération des détails pour avoir les genres et le synopsis complet
            details = client.get_movie_details(m['id'])
            if not details: continue

            genres = ", ".join([genres_map.get(g['id'], '') for g in details.get('genres', [])])

            # On utilise ON DUPLICATE KEY UPDATE pour mettre à jour le synopsis si le film existe déjà
            sql = """INSERT INTO movies
                     (id, title, overview, poster_path, release_date, vote_average, genres)
                     VALUES (%s, %s, %s, %s, %s, %s, %s)
                     ON DUPLICATE KEY UPDATE
                     overview = VALUES(overview),
                     genres = VALUES(genres),
                     vote_average = VALUES(vote_average)"""

            cursor.execute(sql, (
                m['id'],
                m['title'],
                details.get('overview', 'Description non disponible.'), # On prend le synopsis des détails
                m.get('poster_path', ''),
                m.get('release_date', ''),
                m.get('vote_average', 0),
                genres
            ))
            count += 1
        conn.commit()

    print(f"{count} films mis à jour avec succès.")
    cursor.close()
    conn.close()

if __name__ == "__main__":
    import_movies(pages=250)