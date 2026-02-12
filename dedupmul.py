df.sort_values("signup_date", ascending=False, inplace=True)

multi_plan_emails = (
    df.groupby("email")["plan"]
    .nunique()
    .loc[lambda x: x > 1]
    .index
)

df["is_multi_plan"] = df["email"].isin(multi_plan_emails)
df = df.drop_duplicates(subset="email", keep="first")
