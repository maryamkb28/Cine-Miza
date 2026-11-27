import mysql.connector
from config import DB_CONFIG

def get_connection():
    config = DB_CONFIG.copy()
    config['autocommit'] = True # <-- C'est important pour les longues importations
    return mysql.connector.connect(**config)