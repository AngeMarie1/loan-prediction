from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd
import joblib
from pathlib import Path
import warnings

# =====================================================
# BASE DIRECTORY
# =====================================================
BASE_DIR = Path(__file__).resolve().parent

# =====================================================
# LOAD MODEL AND PREPROCESSING OBJECTS
# =====================================================
warnings.filterwarnings("ignore", message="X does not have valid feature names*")

try:
    model = joblib.load(BASE_DIR / "model.pkl")
    scaler = joblib.load(BASE_DIR / "scaler.pkl")
    label_encoders = joblib.load(BASE_DIR / "label_encoders.pkl")
    feature_names = joblib.load(BASE_DIR / "feature_names.pkl")
    print("✅ Model and objects loaded successfully")
except Exception as e:
    print(f"❌ Error loading files: {e}")
    exit()

# =====================================================
# FLASK APP
# =====================================================
app = Flask(__name__)
CORS(app)  # <-- ENABLE CORS FOR ALL DOMAINS

# SINGLE PREDICTION
@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    required_fields = ['annual_income','debt_to_income_ratio','credit_score','loan_amount','interest_rate',
                       'gender','marital_status','education_level','employment_status','loan_purpose','grade_subgrade']

    for f in required_fields:
        if f not in data:
            return jsonify({"error": f"Missing field: {f}"}), 400

    # Create DataFrame
    test_data = pd.DataFrame({f: [data[f]] for f in required_fields})

    # Encode categorical features
    cat_cols = ['gender','marital_status','education_level','employment_status','loan_purpose','grade_subgrade']
    for col in cat_cols:
        if col in label_encoders:
            le = label_encoders[col]
            value = test_data.at[0, col].title() if col != 'grade_subgrade' else test_data.at[0, col].upper()
            if value in le.classes_:
                test_data[col] = le.transform([value])
            else:
                test_data[col] = le.transform([le.classes_[0]])

    # Correct order and scale
    test_data = test_data[feature_names]
    test_data_scaled = scaler.transform(test_data)

    # Predict
    prediction = model.predict(test_data_scaled)[0]
    proba = model.predict_proba(test_data_scaled)[0]

    return jsonify({
        "prediction": "APPROVED ✅" if prediction==1 else "REJECTED ❌",
        "approval_probability": round(float(proba[1])*100, 2),
        "rejection_probability": round(float(proba[0])*100, 2)
    })

# BATCH PREDICTION
@app.route('/batch_predict', methods=['POST'])
def batch_predict():
    if 'file' not in request.files:
        return jsonify({"error": "No file uploaded"}), 400

    file = request.files['file']
    if file.filename.endswith('.csv'):
        df = pd.read_csv(file)
    elif file.filename.endswith(('.xls', '.xlsx')):
        df = pd.read_excel(file)
    else:
        return jsonify({"error": "Invalid file type"}), 400

    results = []
    for _, row in df.iterrows():
        input_data = row.to_dict()
        res = predict_single(input_data)
        results.append({**input_data, **res})

    return jsonify(results)

def predict_single(data):
    cat_cols = ['gender','marital_status','education_level','employment_status','loan_purpose','grade_subgrade']
    test_data = pd.DataFrame({f:[data[f]] for f in data})
    for col in cat_cols:
        if col in label_encoders:
            le = label_encoders[col]
            value = test_data.at[0,col].title() if col != 'grade_subgrade' else test_data.at[0,col].upper()
            if value in le.classes_:
                test_data[col] = le.transform([value])
            else:
                test_data[col] = le.transform([le.classes_[0]])
    test_data = test_data[feature_names]
    test_data_scaled = scaler.transform(test_data)
    pred = model.predict(test_data_scaled)[0]
    proba = model.predict_proba(test_data_scaled)[0]
    return {
        "prediction": "APPROVED ✅" if pred==1 else "REJECTED ❌",
        "approval_probability": round(float(proba[1])*100, 2),
        "rejection_probability": round(float(proba[0])*100, 2)
    }

if __name__ == "__main__":
    app.run(host='0.0.0.0', port=5000, debug=True)
