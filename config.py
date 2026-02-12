import pandas as pd
import re

# -----------------------------
# Configuration
# -----------------------------
INPUT_FILE = "members.csv"
FINAL_FILE = "members_final.csv"
QUARANTINE_FILE = "quarantine.csv"

LOW_QUALITY_KEYWORDS = ["test", "dummy", "fake", "asdf", "sample"]
REQUIRED_COLUMNS = ["name", "email", "signup_date", "plan"]

# -----------------------------
# Helper Functions
# -----------------------------
def standardize_date(date_value):
    """Convert date to YYYY-MM-DD, invalid dates become NaT"""
    return pd.to_datetime(date_value, errors="coerce").dt.date

def is_low_quality(row):
    """Identify test/garbage data"""
    combined_text = " ".join(str(v).lower() for v in row.values)

    # keyword-based detection
    if any(word in combined_text for word in LOW_QUALITY_KEYWORDS):
        return True

    # invalid or missing email
    email = str(row.get("email", ""))
    if not re.match(r"[^@]+@[^@]+\.[^@]+", email):
        return True

    # missing required fields
    for col in REQUIRED_COLUMNS:
        if pd.isna(row.get(col)) or str(row.get(col)).strip() == "":
            return True

    return False

# -----------------------------
# Load Data
# -----------------------------
df = pd.read_csv(INPUT_FILE)

# -----------------------------
# Standardize Dates
# -----------------------------
df["signup_date"] = standardize_date(df["signup_date"])

# -----------------------------
# Flag Low-Quality Leads
# -----------------------------
df["is_low_quality"] = df.apply(is_low_quality, axis=1)

quarantine_df = df[df["is_low_quality"]].copy()
clean_df = df[~df["is_low_quality"]].copy()

# -----------------------------
# Deduplication + Multi-Plan Logic
# -----------------------------
# Assume email uniquely identifies a person
clean_df.sort_values("signup_date", ascending=False, inplace=True)

# Detect users with multiple plans
plan_counts = clean_df.groupby("email")["plan"].nunique()
multi_plan_emails = plan_counts[plan_counts > 1].index

clean_df["is_multi_plan"] = clean_df["email"].isin(multi_plan_emails)

# Keep the most recent signup per person
clean_df = clean_df.drop_duplicates(subset="email", keep="first")

# -----------------------------
# Save Outputs
# -----------------------------
clean_df.drop(columns=["is_low_quality"]).to_csv(FINAL_FILE, index=False)
quarantine_df.to_csv(QUARANTINE_FILE, index=False)

print("Processing complete:")
print(f"- Final clean leads: {FINAL_FILE}")
print(f"- Quarantined leads: {QUARANTINE_FILE}")
