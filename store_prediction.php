<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['error' => 'No data received']);
    exit;
}

// Required fields
$applicant_name = $data['applicant_name'] ?? null;
$annual_income = isset($data['annual_income']) ? (float)$data['annual_income'] : null;
$debt_to_income_ratio = isset($data['debt_to_income_ratio']) ? (float)$data['debt_to_income_ratio'] : null;
$credit_score = isset($data['credit_score']) ? (int)$data['credit_score'] : null;
$loan_amount = isset($data['loan_amount']) ? (float)$data['loan_amount'] : null;
$interest_rate = isset($data['interest_rate']) ? (float)$data['interest_rate'] : null;

// Optional fields
$gender = $data['gender'] ?: null;
$marital_status = $data['marital_status'] ?: null;
$education_level = $data['education_level'] ?: null;
$employment_status = $data['employment_status'] ?: null;
$loan_purpose = $data['loan_purpose'] ?: null;
$grade_subgrade = $data['grade_subgrade'] ?: null;

// Prediction results
$prediction = $data['prediction'] ?? null;
$approval_probability = isset($data['approval_probability']) ? (float)$data['approval_probability'] : null;
$rejection_probability = isset($data['rejection_probability']) ? (float)$data['rejection_probability'] : null;

$conn = new mysqli("localhost", "root", "", "loan_predection");
if ($conn->connect_error) {
    echo json_encode(['error' => $conn->connect_error]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO predictions (
        applicant_name,
        annual_income,
        debt_to_income_ratio,
        credit_score,
        loan_amount,
        interest_rate,
        gender,
        marital_status,
        education_level,
        employment_status,
        loan_purpose,
        grade_subgrade,
        prediction,
        approval_probability,
        rejection_probability,
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
");

if (!$stmt) {
    echo json_encode(['error' => $conn->error]);
    exit;
}

// Bind parameters: s = string, d = double, i = int
$stmt->bind_param(
    "sddidddssssssdd",
    $applicant_name,
    $annual_income,
    $debt_to_income_ratio,
    $credit_score,
    $loan_amount,
    $interest_rate,
    $gender,
    $marital_status,
    $education_level,
    $employment_status,
    $loan_purpose,
    $grade_subgrade,
    $prediction,
    $approval_probability,
    $rejection_probability
);

if ($stmt->execute()) {
    echo json_encode(['success' => 'Prediction saved successfully']);
} else {
    echo json_encode(['error' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
