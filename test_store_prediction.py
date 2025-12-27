import requests
import json

URL = "http://127.0.0.1:5000/predict"

# ===============================
# TEST CASE 1 – LIKELY APPROVED
# ===============================
approved_case = {
    "annual_income": 85000,
    "debt_to_income_ratio": 0.25,
    "credit_score": 720,
    "loan_amount": 15000,
    "interest_rate": 8.5,
    "gender": "Male",
    "marital_status": "Married",
    "education_level": "Bachelor",
    "employment_status": "Employed",
    "loan_purpose": "Home",
    "grade_subgrade": "A1"
}

# ===============================
# TEST CASE 2 – LIKELY REJECTED
# ===============================
rejected_case = {
    "annual_income": 22000,
    "debt_to_income_ratio": 0.68,
    "credit_score": 520,
    "loan_amount": 18000,
    "interest_rate": 19.5,
    "gender": "Female",
    "marital_status": "Single",
    "education_level": "Bachelor",
    "employment_status": "employed",
    "loan_purpose": "Business",
    "grade_subgrade": "B1"
}

def test_case(title, payload):
    print("\n" + "="*50)
    print(title)
    print("="*50)

    response = requests.post(URL, json=payload)

    if response.status_code == 200:
        data = response.json()
        print("Prediction:", data["prediction"])
        print("Approval Probability:", round(data["approval_probability"] * 100, 2), "%")
        print("Rejection Probability:", round(data["rejection_probability"] * 100, 2), "%")
    else:
        print("❌ Error:", response.status_code)
        print(response.text)


if __name__ == "__main__":
    test_case("TEST 1: APPROVED CASE", approved_case)
    test_case("TEST 2: REJECTED CASE", rejected_case)
