def test_date_standardization():
    df = pd.DataFrame({"signup_date": ["01/02/2024"]})
    df["signup_date"] = pd.to_datetime(df["signup_date"], errors="coerce")
    assert str(df["signup_date"][0].date()) == "2024-01-02"

def test_invalid_email_flag():
    row = {"email": "invalidemail"}
    assert not re.match(r"[^@]+@[^@]+\.[^@]+", row["email"])

def test_multi_plan_flag():
    df = pd.DataFrame({
        "email": ["a@test.com", "a@test.com"],
        "plan": ["Plan A", "Plan B"]
    })
    assert df.groupby("email")["plan"].nunique()[0] == 2
