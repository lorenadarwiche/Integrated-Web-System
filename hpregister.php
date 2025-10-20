<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); // Start session at the beginning

$config = include 'configure2.php';
$conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

if ($conn->connect_error) {
    die("<center><h1>Database Connection failed: " . $conn->connect_error . "</h1><p>Please ensure XAMPP MySQL is running and the database 'registeredUsers' exists.</p></center>");
}

$errorMessage = '';
$successMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userRegistration = $_POST['userRegistration'];
    $passRegistration = $_POST['passRegistration'];

    // Check if username already exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $checkStmt->bind_param("s", $userRegistration);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $errorMessage = "Username already exists! Please choose a different username.";
        $checkStmt->close();
    } else {
        $checkStmt->close();
        
        // Hash the password
        $passwordHash = password_hash($passRegistration, PASSWORD_DEFAULT);

        // Use prepared statements to insert the user
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $userRegistration, $passwordHash);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            // Redirect to login page on success
            header("Location: hplogin.php?registered=1");
            exit();
        } else {
            $errorMessage = "Error during registration: " . $stmt->error;
            $stmt->close();
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Registration System</title>
    <link rel="stylesheet" href="styling.css">
    <style>
        .registerBox {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            width: 400px;
            margin: 0 auto;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
        }

        .registerBox:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        form label {
            font-size: 1.1em;
            color: #504136;
            text-align: left;
        }

        form input[type="text"],
        form input[type="password"] {
            width: 100%;
            max-width: 100%;
        }

        .error { 
            color: #504136;
            font-weight: bold; 
            margin: 20px auto; 
            padding: 15px 25px;
            border: 2px solid #ff4444;
            background: rgba(255, 68, 68, 0.2);
            backdrop-filter: blur(10px);
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(255, 68, 68, 0.3);
        }
        
        .success { 
            color: #504136;
            font-weight: bold;
            margin: 20px auto;
            padding: 15px 25px;
            border: 2px solid #9CAF88;
            background: rgba(156, 175, 136, 0.2);
            backdrop-filter: blur(10px);
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(156, 175, 136, 0.3);
        }
    </style>
</head>
<body>
    <center>
        <!-- Registration Form -->
        
        <br><br><br>
        <h1>Register</h1>
        
        <?php if (!empty($errorMessage)): ?>
            <div class="error"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($successMessage)): ?>
            <div class="success"><?php echo htmlspecialchars($successMessage); ?></div>
        <?php endif; ?>
        
        <div class="registerBox">
            <h2>
                <form action="hpregister.php" method="POST">
                    <!--creates a label for the username-->
                    <label for="userRegistration">Username:</label>
                    <!--Creates a text field where the user can -->
                    <input type="text" name="userRegistration" required><br>

                    <label for="passRegistration">Password:</label>
                    <input type="password" name="passRegistration" required><br>

                    <input type="submit" value="Register">
                </form>
            </h2>
        </div>
        <h3><a href='homepage.html'>Already have an account? Login here</a></h3>
    </center>
</body>
</html>
