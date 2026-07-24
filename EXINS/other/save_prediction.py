from database import get_connection

def save_prediction(category, forecast_date, prediction):

    conn = get_connection()
    cursor = conn.cursor()

    sql = """
    INSERT INTO sales_forecasts
    (forecast_date, category, predicted_sales)
    VALUES (%s,%s,%s)
    """

    cursor.execute(sql, (
        forecast_date,
        category,
        prediction
    ))

    conn.commit()

    cursor.close()
    conn.close()