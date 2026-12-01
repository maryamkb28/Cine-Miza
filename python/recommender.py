import numpy as np
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
from sklearn.preprocessing import normalize
from scipy.sparse import csr_matrix
from db import get_connection

W_CONTENT, W_COLLAB, W_POP = 0.50, 0.35, 0.15

_cache = {"movies": None, "content_sim": None, "collab_sim": None, "pop": None}


def _build_model():
    """Calculé une seule fois (puis à rafraîchir quand tu ajoutes des films/favoris)."""
    conn = get_connection()
    movies = pd.read_sql("SELECT id, title, genres, overview FROM movies", conn)
    favs = pd.read_sql("SELECT user_id, movie_id FROM favorites", conn)
    conn.close()

    movies = movies.reset_index(drop=True)
    id_to_idx = {mid: i for i, mid in enumerate(movies["id"])}

    # --- 1. Contenu : genres (répétés pour peser plus) + synopsis ---
    genres = movies["genres"].fillna("").str.replace("|", " ").str.replace(",", " ")
    text = (genres + " ") * 3 + movies["overview"].fillna("")
    tfidf = TfidfVectorizer(stop_words="english", ngram_range=(1, 2),
                            min_df=1, sublinear_tf=True)
    content_sim = cosine_similarity(tfidf.fit_transform(text))

    # --- 2. Collaboratif item-item (favoris de tous les utilisateurs) ---
    n = len(movies)
    favs = favs[favs["movie_id"].isin(id_to_idx)]
    if favs.empty:
        collab_sim = np.zeros((n, n))
        pop = np.zeros(n)
    else:
        users = {u: i for i, u in enumerate(favs["user_id"].unique())}
        rows = favs["user_id"].map(users)
        cols = favs["movie_id"].map(id_to_idx)
        mat = csr_matrix((np.ones(len(favs)), (rows, cols)), shape=(len(users), n))
        collab_sim = cosine_similarity(mat.T)          # films x films
        # --- 3. Popularité (nb de favoris, écrasé par log) ---
        counts = np.asarray(mat.sum(axis=0)).ravel()
        pop = np.log1p(counts)
        pop = pop / pop.max() if pop.max() > 0 else pop

    _cache.update(movies=movies, content_sim=content_sim,
                  collab_sim=collab_sim, pop=pop, id_to_idx=id_to_idx)


def _norm(v):
    """Normalise un vecteur de scores entre 0 et 1."""
    rng = v.max() - v.min()
    return (v - v.min()) / rng if rng > 0 else np.zeros_like(v)


def get_recommendations_for_user(user_id, top_n=10):
    if _cache["movies"] is None:
        _build_model()

    movies = _cache["movies"]
    id_to_idx = _cache["id_to_idx"]

    conn = get_connection()
    df_fav = pd.read_sql("SELECT movie_id FROM favorites WHERE user_id = %s",
                         conn, params=(user_id,))
    conn.close()

    fav_idx = [id_to_idx[m] for m in df_fav["movie_id"] if m in id_to_idx]
    if not fav_idx:
        return []

    # Moyenne (et non somme) -> profil utilisateur équilibré
    content = _norm(_cache["content_sim"][fav_idx].mean(axis=0))
    collab = _norm(_cache["collab_sim"][fav_idx].mean(axis=0))
    pop = _cache["pop"]

    score = W_CONTENT * content + W_COLLAB * collab + W_POP * pop
    score[fav_idx] = -1                      # exclure les favoris

    top = np.argsort(score)[::-1][:top_n]
    return [{
        "id": int(movies.iloc[i]["id"]),
        "title": movies.iloc[i]["title"],
        "score": round(float(score[i]), 4),
    } for i in top]


def refresh_model():
    """À appeler après ajout/suppression de films ou de favoris (ou via cron)."""
    _build_model()