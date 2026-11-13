# Algorithme simple de recommandation basé sur le contenu (TF-IDF sur les genres)
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
from db import get_connection
import pandas as pd

def get_recommendations_for_user(user_id, top_n=10):
    conn = get_connection()

    # 1. Récupérer les films favoris de l'utilisateur
    query_fav = """
        SELECT m.id, m.genres FROM movies m
        JOIN favorites f ON m.id = f.movie_id
        WHERE f.user_id = %s
    """
    df_fav = pd.read_sql(query_fav, conn, params=(user_id,))

    if df_fav.empty:
        return [] # Pas de favoris, pas de reco personnalisée

    # 2. Récupérer tous les films pour calculer la similarité
    df_all = pd.read_sql("SELECT id, title, genres FROM movies", conn)

    # 3. TF-IDF sur les genres
    tfidf = TfidfVectorizer(stop_words='english')
    tfidf_matrix = tfidf.fit_transform(df_all['genres'].fillna(''))

    # 4. Calcul de similarité
    cosine_sim = cosine_similarity(tfidf_matrix)

    # 5. Indices des films favoris
    fav_indices = df_all[df_all['id'].isin(df_fav['id'])].index.tolist()

    # 6. Somme des similarités
    sim_scores = sum([cosine_sim[i] for i in fav_indices])

    # 7. Trier et exclure les films déjà favoris
    sim_scores = list(enumerate(sim_scores))
    sim_scores = sorted(sim_scores, key=lambda x: x[1], reverse=True)

    # Filtrer les IDs déjà présents dans les favoris
    fav_ids = df_fav['id'].tolist()
    recommendations = []
    for idx, score in sim_scores:
        movie_id = df_all.iloc[idx]['id']
        if movie_id not in fav_ids:
            recommendations.append({
                'id': int(movie_id),
                'title': df_all.iloc[idx]['title'],
                'score': float(score)
            })
        if len(recommendations) >= top_n:
            break

    conn.close()
    return recommendations