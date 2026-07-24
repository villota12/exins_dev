import pandas as pd

def create_features(df):

    df["Date"] = pd.to_datetime(df["Date"])

    df = df.sort_values(["Category","Date"])

    df["Year"] = df["Date"].dt.year
    df["Month"] = df["Date"].dt.month
    df["Day"] = df["Date"].dt.day
    df["DayOfWeek"] = df["Date"].dt.dayofweek

    df["Lag1"] = (
        df.groupby("Category")["Total"]
        .shift(1)
    )

    df["Lag7"] = (
        df.groupby("Category")["Total"]
        .shift(7)
    )

    df["Rolling7"] = (
        df.groupby("Category")["Total"]
        .rolling(7)
        .mean()
        .reset_index(level=0,drop=True)
    )

    df = df.dropna()

    return df