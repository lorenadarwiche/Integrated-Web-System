<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// Test 1: Check if config file exists
echo "<h2>Test 1: Configuration File</h2>";
if (file_exists('configure2.php')) {
    echo "✓ configure2.php exists<br>";
    $config = include 'configure2.php';
    echo "Server: " . $config['servername'] . "<br>";
    echo "Username: " . $config['username'] . "<br>";
    echo "Password: " . (empty($config['password']) ? "(empty)" : "***") . "<br>";
    echo "Database: " . $config['dbname'] . "<br><br>";
} else {
    echo "✗ configure2.php NOT found<br>";
    exit;
}

// Test 2: Check MySQL connection
echo "<h2>Test 2: MySQL Connection</h2>";
$conn = new mysqli($config['servername'], $config['username'], $config['password']);
if ($conn->connect_error) {
    echo "✗ MySQL Connection FAILED: " . $conn->connect_error . "<br>";
    echo "<p style='color: red;'><strong>ERROR: Cannot connect to MySQL!</strong></p>";
    echo "<p>Please ensure:</p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started in XAMPP Control Panel</li>";
    echo "</ul>";
    exit;
} else {
    echo "✓ MySQL Connection successful<br><br>";
}

// Test 3: Check if database exists
echo "<h2>Test 3: Database Existence</h2>";
$db_check = $conn->query("SHOW DATABASES LIKE 'registeredUsers'");
if ($db_check->num_rows > 0) {
    echo "✓ Database 'registeredUsers' exists<br><br>";
} else {
    echo "✗ Database 'registeredUsers' NOT found<br>";
    echo "<p style='color: red;'><strong>ERROR: Database does not exist!</strong></p>";
    echo "<p>To create it, go to phpMyAdmin (http://localhost/phpmyadmin) and run this SQL:</p>";
    echo "<pre>CREATE DATABASE registeredUsers;</pre>";
    $conn->close();
    exit;
}

// Test 4: Select the database
echo "<h2>Test 4: Database Selection</h2>";
if ($conn->select_db($config['dbname'])) {
    echo "✓ Database 'registeredUsers' selected<br><br>";
} else {
    echo "✗ Cannot select database: " . $conn->error . "<br>";
    $conn->close();
    exit;
}

// Test 5: Check if users table exists
echo "<h2>Test 5: Users Table</h2>";
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check->num_rows > 0) {
    echo "✓ Table 'users' exists<br>";
    
    // Show table structure
    $structure = $conn->query("DESCRIBE users");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $structure->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
    
    // Count users
    $count = $conn->query("SELECT COUNT(*) as total FROM users");
    $total = $count->fetch_assoc()['total'];
    echo "Total users in database: <strong>" . $total . "</strong><br><br>";
    
} else {
    echo "✗ Table 'users' NOT found<br>";
    echo "<p style='color: red;'><strong>ERROR: Users table does not exist!</strong></p>";
    echo "<p>To create it, go to phpMyAdmin and run this SQL:</p>";
    echo "<pre>";
    echo "USE registeredUsers;\n";
    echo "CREATE TABLE IF NOT EXISTS users (\n";
    echo "    id INT AUTO_INCREMENT PRIMARY KEY,\n";
    echo "    username VARCHAR(255) NOT NULL,\n";
    echo "    password VARCHAR(255) NOT NULL\n";
    echo ");";
    echo "</pre>";
    $conn->close();
    exit;
}

echo "<h2 style='color: green;'>✓ ALL TESTS PASSED!</h2>";
echo "<p>Your database is set up correctly. The login/registration should work now.</p>";
echo "<p><a href='homepage.html'>Go to Login Page</a> | <a href='registerform.html'>Go to Register Page</a></p>";

$conn->close();
?>
