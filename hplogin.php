<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$config = include 'configure2.php';
$conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

if ($conn->connect_error) {
    die("<center><h1>Database Connection failed: " . $conn->connect_error . "</h1><p>Please ensure XAMPP MySQL is running and the database 'registeredUsers' exists.</p></center>");
}

$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userLogin = $_POST['userLogin'];
    $passLogin = $_POST['passLogin'];

    // Use prepared statements to retrieve user data
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $userLogin);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($passLogin, $row['password'])) {
            $_SESSION['username'] = $userLogin;
            $stmt->close();
            $conn->close();
            // Redirect to dashboard on success
            header("Location: dashboard.php");
            exit();
        } else {
            $errorMessage = "Incorrect password!";
        }
    } else {
        $errorMessage = "Username not found! Please register first.";
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login and Registration System</title>
    <link rel="stylesheet" href="styling.css">
    <style>
        .loginBox {
            border: 2px solid #000;
            padding: 20px;
            width: 300px;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .loginBox:before {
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
        <br><br>
        
        <!-- Login Form -->
        <h1>Login</h1>
        
        <?php if (!empty($errorMessage)): ?>
            <div class="error"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['registered']) && $_GET['registered'] == '1'): ?>
            <div class="success">Registration successful! Please login with your credentials.</div>
        <?php endif; ?>
        
        <h2>
            <div class="loginBox">
                <form action="hplogin.php" method="POST">
                    <label for="userLogin">Username:</label>
                    <input type="text" name="userLogin" required><br>
                    
                    <label for="passLogin">Password:</label>
                    <input type="password" name="passLogin" required><br><br>
                    
                    <input type="submit" value="Login"><br><br>
                    <a href='registerform.html'>Register</a> 
                </form>
            </div>
        </h2>
        <h3><a href='index.html'>Go back to MainPage!</a></h3>
    </center>
</body>
</html>
