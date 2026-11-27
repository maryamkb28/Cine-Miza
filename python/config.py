
import os
from pathlib import Path
from dotenv import load_dotenv

BASE_DIR = Path(__file__).resolve().parent
ENV_PATH = BASE_DIR.parent / ".env"

load_dotenv(dotenv_path=ENV_PATH, override=True)

DB_CONFIG = {
    'host': os.getenv('DB_HOST', 'localhost'),
    'user': os.getenv('DB_USER', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
    'database': os.getenv('DB_NAME', 'cinemiza')
}

TMDB_BEARER_TOKEN = os.getenv('TMDB_BEARER_TOKEN')

if not TMDB_BEARER_TOKEN:
    raise ValueError("TMDB_BEARER_TOKEN introuvable dans .env")

print("Configuration chargée avec succès.")
