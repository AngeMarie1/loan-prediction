<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "loan_predection");
if ($conn->connect_error) {
    die("Database connection failed");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Loan Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f4f6f9; font-family:"Segoe UI"; }
.navbar { background:#0d6efd; }
.navbar-brand, .nav-link { color:#fff !important; }
.card-custom { border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,.1); padding:20px; }
.status-approved { background:#28a745; color:#fff; padding:4px 10px; border-radius:6px; }
.status-rejected { background:#dc3545; color:#fff; padding:4px 10px; border-radius:6px; }
.progress { height:26px; border-radius:10px; overflow:hidden; }
.progress-bar { font-weight:bold; text-align:center; }
#predictionCard { display: none; }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
<div class="container-fluid">
    <a class="navbar-brand"><i class="bi bi-bank2"></i> DASHBOARD-LoanSystem</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <span class="nav-link">Hello, <?= htmlspecialchars($_SESSION['user']) ?></span>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
        </li>
    </ul>
</div>
</nav>

<div class="container mt-4">

<!-- ================= BUTTONS ================= -->
<div class="d-flex gap-2 mb-3">
    <button id="btnSingleLoan" class="btn btn-primary">
        <i class="bi bi-file-earmark-text"></i> Single Loan
    </button>

    <button id="btnBatchUpload" class="btn btn-secondary">
        <i class="bi bi-upload"></i> Batch Upload
    </button>
</div>

<div class="row">
<!-- ================= SINGLE LOAN FORM ================= -->
<div class="col-md-6">
<div class="collapse" id="loanForm">
<div class="card card-custom mb-4">

<h5>Single Loan Application</h5>

<form id="loanFormAjax">
<div class="row">

<input class="form-control mb-3" name="applicant_name" placeholder="Applicant Name" required>
<input class="form-control mb-3" name="annual_income" type="number" required placeholder="Annual Income">
<input class="form-control mb-3" name="debt_to_income_ratio" type="number" step="0.01" required placeholder="Debt Ratio">
<input class="form-control mb-3" name="credit_score" type="number" required placeholder="Credit Score">
<input class="form-control mb-3" name="loan_amount" type="number" required placeholder="Loan Amount">
<input class="form-control mb-3" name="interest_rate" type="number" step="0.01" required placeholder="Interest Rate">

<select class="form-control mb-3" name="gender">
<option value="">Gender</option>
<option>Male</option>
<option>Female</option>
</select>

<select class="form-control mb-3" name="marital_status">
<option value="">Marital Status</option>
<option>Single</option>
<option>Married</option>
</select>

<select class="form-control mb-3" name="education_level">
<option value="">Education</option>
<option>Bachelor</option>
<option>Master</option>
</select>

<select class="form-control mb-3" name="employment_status">
<option value="">Employment</option>
<option>Employed</option>
<option>Self-Employed</option>
</select>

<select class="form-control mb-3" name="loan_purpose">
<option value="">Purpose</option>
<option>Home</option>
<option>Business</option>
</select>

<select class="form-control mb-3" name="grade_subgrade">
<option value="">Grade</option>
<option>A1</option>
<option>B1</option>
</select>

</div>

<button class="btn btn-primary">Predict Loan</button>
</form>

</div>
</div>
</div>

<!-- ================= PREDICTION CARD (INLINE) ================= -->
<div class="col-md-6">
<div id="predictionCard" class="card card-custom">
<div class="card-body position-relative">
<button type="button" class="btn-close position-absolute top-0 end-0 m-2" aria-label="Close" onclick="document.getElementById('predictionCard').style.display='none';"></button>
<h5 class="card-title">Prediction Result</h5>
<p id="cardApplicant"><b>Applicant:</b> </p>
<p id="cardIncome"><b>Annual Income:</b> </p>
<p id="cardLoan"><b>Loan Amount:</b> </p>
<p id="cardCredit"><b>Credit Score:</b> </p>
<p id="cardStatus"><b>Status:</b> </p>
<div class="progress mb-2">
    <div id="cardApproval" class="progress-bar bg-success" style="width:0%">Approval</div>
    <div id="cardRejection" class="progress-bar bg-danger" style="width:0%">Rejection</div>
</div>
</div>
</div>
</div>
</div>

<!-- ================= BATCH UPLOAD ================= -->
<div class="collapse mt-3" id="batchForm">
<div class="card card-custom mb-4">

<h5>Batch Loan Upload (CSV)</h5>

<form id="batchFormAjax" enctype="multipart/form-data">
<input type="file" name="csv_file" accept=".csv" class="form-control mb-3" required>
<button class="btn btn-success">Upload & Predict</button>
</form>

<!-- ================= TEMPLATE CSV ================= -->
<div class="mt-3">
    <h6>Download Template CSV</h6>
    <p>Use this template for batch upload. You can edit/add your data.</p>
    <button class="btn btn-outline-primary" id="downloadTemplate">
        <i class="bi bi-download"></i> Download CSV Template
    </button>
</div>

<div id="batchResult" class="mt-3"></div>

</div>
</div>

<!-- ================= TABLE ================= -->
<h4 class="mt-4">
<i class="bi bi-table"></i> Prediction Records in database
</h4>

<div class="card card-custom mt-3">
<div class="table-responsive">

<table class="table table-bordered table-striped align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Applicant</th>
    <th>Income</th>
    <th>Credit</th>
    <th>Loan</th>
    <th>Status</th>
    <th>Approval %</th>
    <th>Rejection %</th>
    <th>Date</th>
</tr>
</thead>

<tbody>
<?php
$result = $conn->query("SELECT * FROM predictions ORDER BY created_at DESC LIMIT 100");
$i = 1;
while ($row = $result->fetch_assoc()) {
$statusBadge = str_contains($row['prediction'], 'APPROVED')
    ? '<span class="badge bg-success">APPROVED</span>'
    : '<span class="badge bg-danger">REJECTED</span>';
echo "<tr>
<td>{$i}</td>
<td>".htmlspecialchars($row['applicant_name'])."</td>
<td>".number_format($row['annual_income'])."</td>
<td>{$row['credit_score']}</td>
<td>".number_format($row['loan_amount'])."</td>
<td>{$statusBadge}</td>
<td>".round($row['approval_probability'], 2)."%</td>
<td>".round($row['rejection_probability'], 2)."%</td>
<td>{$row['created_at']}</td>
</tr>";
$i++;
}
$conn->close();
?>
</tbody>
</table>

</div>
</div>

</div> <!-- container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ================== MUTUALLY EXCLUSIVE COLLAPSE ==================
const singleBtn = document.getElementById('btnSingleLoan');
const batchBtn = document.getElementById('btnBatchUpload');
const singleForm = new bootstrap.Collapse(document.getElementById('loanForm'), {toggle:false});
const batchForm = new bootstrap.Collapse(document.getElementById('batchForm'), {toggle:false});

singleBtn.addEventListener('click', ()=> {
    batchForm.hide();
    singleForm.toggle();
});

batchBtn.addEventListener('click', ()=> {
    singleForm.hide();
    batchForm.toggle();
});

// ================== SINGLE LOAN ==================
document.getElementById("loanFormAjax").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = {};
    new FormData(this).forEach((v,k)=>formData[k]=v);

    fetch("http://127.0.0.1:5000/predict",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify(formData)
    })
    .then(r=>r.json())
    .then(data=>{
        // show inline card
        const card = document.getElementById('predictionCard');
        card.style.display = 'block';

        document.getElementById('cardApplicant').innerHTML = `<b>Applicant:</b> ${formData.applicant_name}`;
        document.getElementById('cardIncome').innerHTML = `<b>Annual Income:</b> ${formData.annual_income}`;
        document.getElementById('cardLoan').innerHTML = `<b>Loan Amount:</b> ${formData.loan_amount}`;
        document.getElementById('cardCredit').innerHTML = `<b>Credit Score:</b> ${formData.credit_score}`;
        document.getElementById('cardStatus').innerHTML = `<b>Status:</b> ${data.prediction}`;

        const approval = parseFloat(data.approval_probability).toFixed(2);
        const rejection = parseFloat(data.rejection_probability).toFixed(2);

        const approvalBar = document.getElementById('cardApproval');
        const rejectionBar = document.getElementById('cardRejection');

        approvalBar.style.width = approval + '%';
        approvalBar.innerHTML = `Approval ${approval}%`;

        rejectionBar.style.width = rejection + '%';
        rejectionBar.innerHTML = `Rejection ${rejection}%`;

        // save prediction to DB
        return fetch("store_prediction.php",{
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify({...formData, ...data})
        });
    })
    .catch(err=>alert(err.message));
});

// ================== BATCH UPLOAD ==================
document.getElementById("batchFormAjax").addEventListener("submit", function(e){
    e.preventDefault();
    fetch("batch_upload.php",{
        method:"POST",
        body:new FormData(this)
    })
    .then(()=>location.reload());
});

// ================== DOWNLOAD CSV TEMPLATE ==================
document.getElementById("downloadTemplate").addEventListener("click", function(){
    const csvContent = `applicant_name,annual_income,debt_to_income_ratio,credit_score,loan_amount,interest_rate,gender,marital_status,education_level,employment_status,loan_purpose,grade_subgrade
John Doe,45000,0.25,680,5000,12.5,Male,Single,Bachelor,Employed,Business,A1
Jane Smith,60000,0.30,720,8000,10.2,Female,Married,Master,Employed,Home,B1
Alice Johnson,52000,0.28,700,6000,11.5,Female,Single,Bachelor,Employed,Business,B1
Bob Brown,48000,0.20,650,4000,13.0,Male,Married,Master,Self-Employed,Home,A1
Charlie Davis,75000,0.35,740,10000,9.5,Male,Single,Bachelor,Employed,Business,A1
Diana Evans,58000,0.22,710,7000,10.8,Female,Married,Master,Employed,Home,B1`;

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "batch_template.csv";
    link.style.display = "none";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});
</script>

</body>
</html>
