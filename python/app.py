from flask import Flask, request, jsonify
from flask_cors import CORS
from recommender import get_recommendations_for_user
from db import get_connection

app = Flask(__name__)
CORS(app)  # Autorise les requêtes depuis votre site PHP

# --- Route de test (pour vérifier que l'API est en ligne) ---
@app.route('/', methods=['GET'])
def home():
    return jsonify({"message": "API CinéMiza est en ligne", "status": "ok"})

# --- Route de santé ---
@app.route('/health', methods=['GET'])
def health():
    return jsonify({'status': 'ok'})

# --- Route pour les recommandations personnalisées ---
@app.route('/recommend/<int:user_id>', methods=['GET'])
def recommend(user_id):
    recos = get_recommendations_for_user(user_id)
    return jsonify({'recommendations': recos})

# --- Route pour l'assistant en langage naturel (NOUVEAU) ---
@app.route('/search', methods=['POST'])
def search():
    data = request.get_json()
    query = data.get('query', '').lower()

    if not query:
        return jsonify({'error': 'Requête vide'}), 400

    conn = get_connection()
    cursor = conn.cursor(dictionary=True)

    # Recherche simple par mots-clés dans le titre, le synopsis et les genres
    words = [w for w in query.split() if len(w) > 3]  # On ignore les petits mots
    conditions = []
    params = []

    for word in words:
        conditions.append("(title LIKE %s OR overview LIKE %s OR genres LIKE %s)")
        params.extend([f'%{word}%', f'%{word}%', f'%{word}%'])

    if conditions:
        sql = "SELECT * FROM movies WHERE " + " OR ".join(conditions) + " LIMIT 5"
        cursor.execute(sql, params)
        results = cursor.fetchall()
    else:
        results = []

    cursor.close()
    conn.close()

    return jsonify({'movies': results})

# --- Lancement du serveur (TOUJOURS À LA FIN) ---
if __name__ == '__main__':
    app.run(port=5001, debug=True)