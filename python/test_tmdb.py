from tmdb_client import TMDBClient

client = TMDBClient()

movies = client.get_popular_movies(page=1)

if movies:
    print("TMDB CONNECTION: SUCCESS")
    print("Movies received:", len(movies))
    print("First movie:", movies[0].get("title"))
else:
    print("TMDB CONNECTION: FAILED")