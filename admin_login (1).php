 <?php
session_start();
include 'db.php';

// Define admin credentials
$adminUsername = "saitama";
$adminPassword = "capedbaldy";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputUser = $_POST['adminUser'];
    $inputPass = $_POST['adminPass'];

    // Check if the provided credentials match
    if ($inputUser === $adminUsername && $inputPass === $adminPassword) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_view.php"); // Redirect to admin panel
        exit();
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        .input-field {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form method="POST">
            <input type="text" name="adminUser" placeholder="Admin Username" class="input-field" required>
            <input type="password" name="adminPass" placeholder="Password" class="input-field" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>