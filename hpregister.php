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
    <title>Login and Registration System</title>
    <link rel="stylesheet" href="styling.css">
    <style>
        .registerBox {
            border: 2px solid #000;
            padding: 20px;
            width: 300px;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .registerBox:before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: -1;
        }

        .error { 
            color: red; 
            font-weight: bold; 
            margin: 10px 0; 
            padding: 10px;
            border: 2px solid red;
            background-color: #ffe6e6;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        .success { 
            color: green; 
            font-weight: bold; 
            margin: 10px 0; 
            padding: 10px;
            border: 2px solid green;
            background-color: #e6ffe6;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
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
