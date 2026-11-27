
import time

from tmdb_client import TMDBClient
from db import get_connection


def import_movies(pages=5):

    # Initialisation du client TMDB
    client = TMDBClient()

    # Connexion à la base de données
    conn = get_connection()
    cursor = conn.cursor()

    # On désactive l'autocommit pour valider chaque page
    conn.autocommit = False

    # Récupération des genres TMDB
    genres_map = {
        g['id']: g['name']
        for g in client.get_genres()
    }

    count = 0

    # Requête SQL corrigée
    # IMPORTANT : on utilise tmdb_id et non id
    sql = """
        INSERT INTO movies
        (
            tmdb_id,
            title,
            overview,
            poster_path,
            release_date,
            vote_average,
            genres,
            youtube_key
        )
        VALUES (%s, %s, %s, %s, %s, %s, %s, %s)

        ON DUPLICATE KEY UPDATE

        title = COALESCE(NULLIF(VALUES(title), ''), title),

        overview = COALESCE(NULLIF(VALUES(overview), ''), overview),

        poster_path = COALESCE(NULLIF(VALUES(poster_path), ''), poster_path),

        release_date = COALESCE(VALUES(release_date), release_date),

        vote_average = VALUES(vote_average),

        genres = COALESCE(NULLIF(VALUES(genres), ''), genres),

        youtube_key = COALESCE(NULLIF(VALUES(youtube_key), ''), youtube_key)
    """

    try:

        # Parcours des pages TMDB
        for page in range(1, pages + 1):

            movies = client.get_popular_movies(page)

            print(f"\nTraitement de la page {page}/{pages}...")

            for m in movies:

                # Récupération du véritable ID TMDB
                tmdb_id = m['id']

                # Récupération des détails du film
                details = client.get_movie_details(tmdb_id)

                if not details:
                    print(f"Film {tmdb_id} ignoré : détails indisponibles.")
                    continue

                # Récupération du titre
                title = details.get('title') or m.get('title') or ''

                # Récupération des genres
                genres = ", ".join(
                    genres_map.get(g['id'], g.get('name', ''))
                    for g in details.get('genres', [])
                    if genres_map.get(g['id'], g.get('name', ''))
                )

                # ----------------------------------
                # GESTION DU SYNOPSIS (FR -> EN)
                # ----------------------------------

                overview = details.get('overview', '').strip()

                if not overview:

                    details_en = client.get_movie_details(
                        tmdb_id,
                        language='en-US'
                    )

                    if details_en:
                        overview = details_en.get('overview', '').strip()

                if not overview:
                    overview = "Aucune description disponible pour ce film."

                # ----------------------------------
                # RÉCUPÉRATION DE LA BANDE-ANNONCE
                # ----------------------------------

                youtube_key = client.get_movie_videos(tmdb_id)

                # ----------------------------------
                # PRÉPARATION DES DONNÉES
                # ----------------------------------

                poster_path = details.get('poster_path') or None

                release_date = details.get('release_date') or None

                vote_average = details.get('vote_average') or 0

                # ----------------------------------
                # INSERTION OU MISE À JOUR
                # ----------------------------------

                cursor.execute(sql, (
                    tmdb_id,
                    title,
                    overview,
                    poster_path,
                    release_date,
                    vote_average,
                    genres,
                    youtube_key
                ))

                count += 1

                print(f"Film traité : {title} (TMDB ID : {tmdb_id})")

                # Petite pause entre les films
                time.sleep(0.1)

            # Validation de la page
            conn.commit()

            print(
                f"\nPage {page}/{pages} terminée "
                f"({count} films traités au total)."
            )

        print("\n===================================")
        print("IMPORTATION TERMINÉE AVEC SUCCÈS")
        print(f"Nombre de films traités : {count}")
        print("===================================")

    except Exception as e:

        conn.rollback()

        print("\nErreur pendant l'importation :")
        print(e)

        raise

    finally:

        cursor.close()
        conn.close()


if __name__ == "__main__":
   import_movies(pages=250)
