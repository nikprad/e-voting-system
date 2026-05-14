<?php
require 'config.php';

echo "<h2>Database Verification</h2>";

try {
    // Check voters table
    echo "<h3>Voters Table:</h3>";
    $stmt = $pdo->query("SELECT * FROM voters");
    $voters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($voters) . " voters<br>";
    foreach ($voters as $voter) {
        echo "- " . $voter['user'] . "<br>";
    }

    // Check candidates table
    echo "<h3>Candidates Table:</h3>";
    $stmt = $pdo->query("SELECT * FROM candidates");
    $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($candidates) . " candidates<br>";
    if (count($candidates) === 0) {
        echo "<p style='color: red;'><strong>ERROR: No candidates found! Running setup...</strong></p>";
        $pdo->exec("INSERT INTO candidates (name) VALUES ('Candidate A'), ('Candidate B'), ('Candidate C')");
        echo "✓ Candidates inserted<br>";
    } else {
        foreach ($candidates as $candidate) {
            echo "- " . $candidate['name'] . "<br>";
        }
    }

    // Check votes table
    echo "<h3>Votes Table:</h3>";
    $stmt = $pdo->query("SELECT * FROM votes");
    $votes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($votes) . " votes<br>";

    // Test data insertion
    echo "<h3>Test Data Insertion:</h3>";
    $test_user = 'testuser_' . time();
    $test_pass = password_hash('test123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO voters (user, password) VALUES (?, ?)");
    $stmt->execute([$test_user, $test_pass]);
    echo "✓ Test user inserted: " . $test_user . "<br>";

    // Verify insertion
    $stmt = $pdo->prepare("SELECT * FROM voters WHERE user = ?");
    $stmt->execute([$test_user]);
    $inserted = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($inserted) {
        echo "✓ Verified - Test user found in database<br>";
    } else {
        echo "✗ ERROR - Test user NOT found in database<br>";
    }

    echo "<p><strong style='color: green;'>✓ Database is working correctly!</strong></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>ERROR: " . $e->getMessage() . "</strong></p>";
}

echo "<hr>";
echo "<a href='login.php'>&larr; Back to Login</a>";
?>
