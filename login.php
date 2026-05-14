<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($user) || empty($password)) {
        die('Please enter user and password.');
    }

    // Check voter
    $stmt = $pdo->prepare("SELECT * FROM voters WHERE user = ?");
    $stmt->execute([$user]);
    $voter = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($voter && password_verify($password, $voter['password'])) {
        $_SESSION['user'] = $user;
        header('Location: vote.php');
        exit;
    } else {
        $error = 'Invalid login credentials.';
    }
}

// Display login form (include login.html or create form)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Voting Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="card login-card p-4 shadow-lg">
            <h2 class="text-center mb-3 fw-bold">E-Voting System</h2>
            <p class="text-center text-muted mb-4">Login to continue</p>
            <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">User</label>
                    <input type="text" name="user" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <p class="text-center mt-3 small">
                Don't have an account? <a href="register.php">Register</a>
            </p>
        </div>
    </div>
</body>
</html>