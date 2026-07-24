import mysql.connector
import pandas as pd
from config import *

def load_sales():

    conn = mysql.connector.connect(
        host=DB_HOST,
        user=DB_USER,
        password=DB_PASSWORD,
        database=DB_NAME
    )

    query = """
    SELECT
        DATE(t.transaction_date) AS Date,
        pc.CATEGORY_NAME AS Category,
        SUM(t.amount) AS Total
    FROM transactions t
    JOIN products p
        ON t.product_id = p.id
    JOIN product_category pc
        ON p.category_id = pc.ID
    GROUP BY
        DATE(t.transaction_date),
        pc.CATEGORY_NAME
    ORDER BY Date
    """

    df = pd.read_sql(query, conn)

    conn.close()

    return df