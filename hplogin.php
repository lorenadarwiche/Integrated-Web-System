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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Registration System</title>
    <link rel="stylesheet" href="styling.css">
    <style>
        .loginBox {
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

        .loginBox:hover {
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

        form a {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        form a:hover {
            background: rgba(255, 255, 255, 0.3);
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
