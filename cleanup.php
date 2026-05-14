<?php
require 'config.php';

echo "<h2>Database Cleanup & Setup</h2>";

try {
    // Drop the empty users table
    echo "<h3>Removing conflicting 'users' table...</h3>";
    $pdo->exec("DROP TABLE IF EXISTS users");
    echo "✓ Removed empty 'users' table<br>";

    // Verify voters table
    echo "<h3>Checking 'voters' table...</h3>";
    $stmt = $pdo->query("SELECT * FROM voters");
    $voters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($voters) . " voters<br>";
    foreach ($voters as $voter) {
        echo "- User: " . $voter['user'] . " (ID: " . $voter['id'] . ")<br>";
    }

    // Verify candidates table
    echo "<h3>Checking 'candidates' table...</h3>";
    $stmt = $pdo->query("SELECT * FROM candidates");
    $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($candidates) . " candidates<br>";
    foreach ($candidates as $candidate) {
        echo "- " . $candidate['name'] . "<br>";
    }

    // Verify votes table
    echo "<h3>Checking 'votes' table...</h3>";
    $stmt = $pdo->query("SELECT * FROM votes");
    $votes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($votes) . " votes<br>";

    echo "<p><strong style='color: green;'>✓ Database is now clean and ready!</strong></p>";
    echo "<hr>";
    echo "<h3>You can now login with:</h3>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> voter1 | <strong>Password:</strong> voter1</li>";
    echo "<li><strong>Username:</strong> voter2 | <strong>Password:</strong> voter2</li>";
    echo "<li><strong>Username:</strong> admin | <strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<br><a href='login.php' class='btn btn-primary'>Go to Login</a>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>ERROR: " . $e->getMessage() . "</strong></p>";
}
?>
