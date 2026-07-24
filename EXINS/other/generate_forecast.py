from database import load_sales
from feature_engineering import create_features
from predict import model, encoder
from save_prediction import save_prediction

import pandas as pd
from datetime import timedelta


def generate_all_forecasts():

    # Load sales from MySQL
    df = load_sales()

    # Create forecasting features
    df = create_features(df)

    results = []

    # Predict one forecast for each category
    categories = df["Category"].unique()

    for category in categories:

        category_df = df[df["Category"] == category].copy()

        if len(category_df) == 0:
            continue

        latest = category_df.iloc[-1]

        # Encode category
        category_encoded = encoder.transform([category])[0]

        X = pd.DataFrame([{
            "Category": category_encoded,
            "Year": int(latest["Year"]),
            "Month": int(latest["Month"]),
            "Day": int(latest["Day"]),
            "DayOfWeek": int(latest["DayOfWeek"]),
            "Lag1": float(latest["Lag1"]),
            "Lag7": float(latest["Lag7"]),
            "Rolling7": float(latest["Rolling7"])
        }])

        prediction = float(model.predict(X)[0])

        forecast_date = latest["Date"] + timedelta(days=1)

        save_prediction(
            category,
            forecast_date.strftime("%Y-%m-%d"),
            prediction
        )

        results.append({
            "category": category,
            "forecast_date": forecast_date.strftime("%Y-%m-%d"),
            "prediction": prediction
        })

    return results