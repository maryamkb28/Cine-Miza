from tmdb_client import TMDBClient

client = TMDBClient()

for movie_id in [11, 12, 13, 14, 15, 22, 24, 28, 35]:
    movie = client.get_movie_details(movie_id)

    if movie:
        print(
            movie_id,
            movie.get("title"),
            movie.get("release_date")
        )
    else:
        print(movie_id, "Film introuvable")