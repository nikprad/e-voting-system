<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($user) || empty($password)) {
        $error = 'Please enter user and password.';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO voters (user, password) VALUES (?, ?)");
            $stmt->execute([$user, $hashed_password]);
            $success = 'Registration successful! <a href="login.php">Login here</a>';
        } catch (PDOException $e) {
            $error = 'User already exists or error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Register</div>
                    <div class="card-body">
                        <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>
                        <?php if (isset($success)) echo "<p class='text-success'>$success</p>"; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label>User</label>
                                <input type="text" name="user" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Register</button>
                        </form>
                        <p class="mt-3"><a href="login.php">Already have an account? Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>