<!-- dashboard.php -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Content Management & Shopping Cart</title>
    <link rel="stylesheet" href="mystyle.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .welcome-banner {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
        }

        .welcome-banner h1 {
            margin: 0;
            color: white;
            font-size: 2.5em;
        }

        .section {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
        }

        .section h2 {
            color: white;
            font-size: 2em;
            margin-bottom: 20px;
            text-align: center;
        }

        table {
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            font-weight: 600;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover {
            background: rgba(102, 126, 234, 0.1);
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="welcome-banner">
        <h1>🎯 Dashboard</h1>
        <p style="color: white; font-size: 1.2em; margin: 10px 0;">Welcome! Manage your content and shop below.</p>
    </div>

    <div class="section">
        <h2>✏️ Content Management</h2>
        <?php
            session_start();
            include('contentEdit.php');
        ?>
    </div>

    <div class="section">
        <?php include('productList.php'); ?>
    </div>
</div>

</body>
</html>
