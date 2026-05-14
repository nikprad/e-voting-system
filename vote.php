<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $candidate_id = $_POST['candidate'] ?? '';

    if (empty($candidate_id)) {
        die('Please select a candidate.');
    }

    // Check if already voted
    $stmt = $pdo->prepare("SELECT voted FROM voters WHERE user = ?");
    $stmt->execute([$user]);
    $voter = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($voter['voted'] == 1) {
        die('You have already voted!');
    }

    // Insert vote
    $stmt = $pdo->prepare("INSERT INTO votes (candidate_id) VALUES (?)");
    $stmt->execute([$candidate_id]);

    // Update voted
    $stmt = $pdo->prepare("UPDATE voters SET voted = 1 WHERE user = ?");
    $stmt->execute([$user]);

    header('Location: conformation.php');
    exit;
}

// Fetch candidates
$stmt = $pdo->query("SELECT * FROM candidates");
$candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cast Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style> body { background: linear-gradient(135deg,#1d2b64,#f8cdda); } </style>
</head>
<body>
    <div class="app-center">
        <div class="card-glass">
            <h2 class="h1 text-center-white">Cast Your Vote</h2>
            <form method="post">
                <div class="mb-2">
                    <?php foreach ($candidates as $candidate): ?>
                        <label class="list-group-item">
                            <input class="form-check-input me-2" type="radio" name="candidate" value="<?php echo $candidate['id']; ?>" required>
                            <?php echo htmlspecialchars($candidate['name']); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="btn-grad mt-2">Submit Vote</button>
            </form>
            <div class="mt-2 text-center">
                <a href="logout.php" class="text-muted-light">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>