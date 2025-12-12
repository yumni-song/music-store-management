# db_config.py
import mysql.connector

DB_CONFIG = {
    "host": "localhost",
    "user": "root",     
    "password": "0311",     
    "database": "music_shop",  
}


def get_connection():
    """
    MySQL DB 연결을 생성해서 반환하는 함수.
    사용 후에는 반드시 conn.close()
    """
    conn = mysql.connector.connect(**DB_CONFIG)
    return conn
