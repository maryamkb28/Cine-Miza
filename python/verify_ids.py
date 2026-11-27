from tmdb_client import TMDBClient
from db import get_connection

client = TMDBClient()
conn = get_connection()
cursor = conn.cursor()

cursor.execute("""
    SELECT id, title, release_date
    FROM movies
    ORDER BY RAND()
    LIMIT 50
""")

movies = cursor.fetchall()

valid = 0
invalid = 0

for movie_id, title, release_date in movies:

    tmdb_movie = client.get_movie_details(movie_id)

    if not tmdb_movie:
        print(f"❌ ID {movie_id} : Introuvable")
        invalid += 1
        continue

    tmdb_date = tmdb_movie.get("release_date")

    if str(release_date) == str(tmdb_date):
        print(f"✅ ID {movie_id} : {title}")
        valid += 1
    else:
        print(f"⚠️ ID {movie_id} : Date différente")
        print(f"   DB   : {release_date}")
        print(f"   TMDB : {tmdb_date}")
        invalid += 1

print("\n========== RÉSULTAT ==========")
print("Films vérifiés :", len(movies))
print("IDs valides :", valid)
print("IDs à vérifier :", invalid)

cursor.close()
conn.close()