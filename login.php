<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $conn = new mysqli("localhost", "root", "", "loan_predection");
    if ($conn->connect_error) die("DB Error");

    $stmt = $conn->prepare(
        "SELECT id, username, password_hash FROM users WHERE username=?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $user, $hash);
        $stmt->fetch();

        if (password_verify($password, $hash)) {

            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            $_SESSION['user_id'] = $id;
            $_SESSION['login_success'] = 
                "Welcome back, $user 👋 Login successful.";

            header("Location: index.php");
            exit;

        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card mx-auto" style="max-width:400px;">
<div class="card-body">

<h4 class="text-center text-primary">Login</h4>

<?php
if (isset($_SESSION['register_success'])) {
    echo '<div class="alert alert-success">'
        . $_SESSION['register_success'] .
        '</div>';
    unset($_SESSION['register_success']);
}
?>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<input class="form-control mb-3" name="username" placeholder="Username" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

<button class="btn btn-primary w-100">Login</button>

<p class="text-center mt-3">
No account? <a href="register.php">Register</a>
</p>
</form>

</div>
</div>
</div>

</body>
</html>
