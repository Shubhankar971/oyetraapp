def quality_score(row, rules):
    score = 0.0
    text = " ".join(str(v).lower() for v in row.values)

    if any(k in text for k in rules["low_quality_keywords"]):
        score += rules["confidence_weights"]["keyword_match"]

    if not re.match(rules["email_regex"], str(row.get("email", ""))):
        score += rules["confidence_weights"]["invalid_email"]

    for field in rules["required_fields"]:
        if pd.isna(row.get(field)) or str(row.get(field)).strip() == "":
            score += rules["confidence_weights"]["missing_field"]
            break

    return round(score, 2)
