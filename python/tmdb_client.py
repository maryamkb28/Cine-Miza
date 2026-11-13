import requests
from config import TMDB_BEARER_TOKEN

class TMDBClient:
    BASE_URL = "https://api.themoviedb.org/3"

    def __init__(self):
        self.headers = {
            "accept": "application/json",
            "Authorization": f"Bearer {TMDB_BEARER_TOKEN}"
        }

    def get_popular_movies(self, page=1):
        url = f"{self.BASE_URL}/movie/popular?language=fr-FR&page={page}"
        r = requests.get(url, headers=self.headers)
        return r.json().get('results', []) if r.status_code == 200 else []

    def get_movie_details(self, movie_id):
        url = f"{self.BASE_URL}/movie/{movie_id}?language=fr-FR"
        r = requests.get(url, headers=self.headers)
        return r.json() if r.status_code == 200 else None

    def get_genres(self):
        url = f"{self.BASE_URL}/genre/movie/list?language=fr"
        r = requests.get(url, headers=self.headers)
        return r.json().get('genres', [])