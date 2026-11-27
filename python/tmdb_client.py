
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
        url = f"{self.BASE_URL}/movie/popular"
        params = {
            "language": "fr-FR",
            "page": page
        }

        response = requests.get(
            url, headers=self.headers, params=params, timeout=20
        )

        if response.status_code == 200:
            return response.json().get("results", [])

        return []

    def get_movie_details(self, movie_id, language="fr-FR"):
        url = f"{self.BASE_URL}/movie/{movie_id}"
        params = {"language": language}

        response = requests.get(
            url, headers=self.headers, params=params, timeout=20
        )

        if response.status_code == 200:
            return response.json()

        return None

    def get_genres(self):
        url = f"{self.BASE_URL}/genre/movie/list"
        params = {"language": "fr"}

        response = requests.get(
            url, headers=self.headers, params=params, timeout=20
        )

        if response.status_code == 200:
            return response.json().get("genres", [])

        return []

    def get_movie_videos(self, movie_id):
        url = f"{self.BASE_URL}/movie/{movie_id}/videos"
        params = {"language": "fr-FR"}

        response = requests.get(
            url, headers=self.headers, params=params, timeout=20
        )

        if response.status_code == 200:
            videos = response.json().get("results", [])

            for video in videos:
                if (
                    video.get("site") == "YouTube"
                    and video.get("type") == "Trailer"
                ):
                    return video.get("key")

        return None

    def get_movie_watch_providers(self, movie_id, region="MA"):
        url = f"{self.BASE_URL}/movie/{movie_id}/watch/providers"

        response = requests.get(
            url, headers=self.headers, timeout=20
        )

        if response.status_code != 200:
            return None, []

        results = response.json().get("results", {})
        country_data = results.get(region, {})

        watch_link = country_data.get("link")

        providers = []

        # Les différentes possibilités de visionnage
        for category in ["flatrate", "free", "ads", "rent", "buy"]:
            for provider in country_data.get(category, []):
                name = provider.get("provider_name")

                if name and name not in providers:
                    providers.append(name)

        return watch_link, providers
