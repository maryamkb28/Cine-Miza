from flask import Flask, jsonify
from recommender import get_recommendations_for_user

app = Flask(__name__)

@app.route('/recommend/<int:user_id>', methods=['GET'])
def recommend(user_id):
    recos = get_recommendations_for_user(user_id)
    return jsonify({'recommendations': recos})

@app.route('/health', methods=['GET'])
def health():
    return jsonify({'status': 'ok'})

if __name__ == '__main__':
    app.run(port=5001, debug=True)