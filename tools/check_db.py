import mysql.connector

try:
    conn = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="eventique"
    )
    cursor = conn.cursor()
    
    # Get schema
    cursor.execute("SHOW CREATE TABLE vendor")
    schema = cursor.fetchone()[1]
    print("--- SCHEMA ---")
    print(schema)
    
    # Get status counts
    cursor.execute("SELECT status_verifikasi, COUNT(*) FROM vendor GROUP BY status_verifikasi")
    results = cursor.fetchall()
    print("\n--- STATUS COUNTS ---")
    for row in results:
        print(f"'{row[0]}': {row[1]}")
        
    cursor.close()
    conn.close()
except Exception as e:
    print(f"Error: {e}")
