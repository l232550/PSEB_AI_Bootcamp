import sqlite3

connection=sqlite3.connect("sales.db")
cursor=connection.cursor()

print("database connected successfully!")

connection.close()