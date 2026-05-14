<?php
require 'config.php';

echo "<h2>Create Users Table</h2>";

try {
    // Create users table
    echo "<h3>Creating 'users' table...</h3>";
    
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user', 'voter') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "✓ Users table created successfully<br><br>";

    // Insert sample admin user
    echo "<h3>Inserting sample data...</h3>";
    
    $users_data = [
        ['name' => 'Admin User', 'email' => 'admin@evoting.com', 'username' => 'admin', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin'],
        ['name' => 'John Doe', 'email' => 'john@evoting.com', 'username' => 'john', 'password' => password_hash('john123', PASSWORD_DEFAULT), 'role' => 'user'],
        ['name' => 'Jane Smith', 'email' => 'jane@evoting.com', 'username' => 'jane', 'password' => password_hash('jane123', PASSWORD_DEFAULT), 'role' => 'voter']
    ];

    $stmt = $pdo->prepare("INSERT INTO users (name, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($users_data as $user) {
        $stmt->execute([
            $user['name'],
            $user['email'],
            $user['username'],
            $user['password'],
            $user['role']
        ]);
        echo "✓ Added user: " . $user['username'] . "<br>";
    }

    // Show all users
    echo "<h3>Users in database:</h3>";
    $users = $pdo->query("SELECT id, name, email, username, role, created_at FROM users")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Created</th></tr>";
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td>" . $user['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<p><strong style='color: green;'>✓ Users table created and populated successfully!</strong></p>";
    
    echo "<hr>";
    echo "<h3>Test Credentials:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Username</th><th>Password</th><th>Role</th></tr>";
    echo "<tr><td>admin</td><td>admin123</td><td>admin</td></tr>";
    echo "<tr><td>john</td><td>john123</td><td>user</td></tr>";
    echo "<tr><td>jane</td><td>jane123</td><td>voter</td></tr>";
    echo "</table>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>ERROR: " . $e->getMessage() . "</strong></p>";
}
?>
