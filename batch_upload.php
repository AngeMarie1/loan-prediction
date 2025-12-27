<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!isset($_FILES['csv_file'])) {
    echo json_encode(['error' => 'No file uploaded']);
    exit;
}

$file = fopen($_FILES['csv_file']['tmp_name'], 'r');
if (!$file) {
    echo json_encode(['error' => 'Cannot read file']);
    exit;
}

$conn = new mysqli("localhost", "root", "", "loan_predection");
if ($conn->connect_error) {
    echo json_encode(['error' => $conn->connect_error]);
    exit;
}

$headers = fgetcsv($file); // first row
$total = $saved = $failed = 0;

while (($row = fgetcsv($file)) !== false) {
    $total++;

    $data = array_combine($headers, $row);

    // Call Flask API
    $ch = curl_init("http://127.0.0.1:5000/predict");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $prediction = json_decode($response, true);
    if (!$prediction || !isset($prediction['prediction'])) {
        $failed++;
        continue;
    }

    // Insert into DB
    $stmt = $conn->prepare("
        INSERT INTO predictions (
            applicant_name, annual_income, debt_to_income_ratio, credit_score,
            loan_amount, interest_rate, gender, marital_status,
            education_level, employment_status, loan_purpose, grade_subgrade,
            prediction, approval_probability, rejection_probability, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->bind_param(
        "sddiddsssssssdd",
        $data['applicant_name'],
        $data['annual_income'],
        $data['debt_to_income_ratio'],
        $data['credit_score'],
        $data['loan_amount'],
        $data['interest_rate'],
        $data['gender'],
        $data['marital_status'],
        $data['education_level'],
        $data['employment_status'],
        $data['loan_purpose'],
        $data['grade_subgrade'],
        $prediction['prediction'],
        $prediction['approval_probability'],
        $prediction['rejection_probability']
    );

    if ($stmt->execute()) {
        $saved++;
    } else {
        $failed++;
    }

    $stmt->close();
}

fclose($file);
$conn->close();

echo json_encode([
    'total' => $total,
    'saved' => $saved,
    'failed' => $failed
]);
exit;
