 <?php
session_start();
include 'db.php'; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_POST['userID'];
    $password = $_POST['password'];

    // Admin login check
    if ($userID === "admin" && $password === "adminpass") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    }

    // Flag to track login success
    $loginSuccess = false;

    // Check in 2nd year table
    $stmt2 = $conn->prepare("SELECT * FROM users_2nd_year WHERE username = ? AND password = ?");
    $stmt2->bind_param("ss", $userID, $password);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if ($result2 && $result2->num_rows > 0) {
        $_SESSION['userID'] = $userID;
        $_SESSION['year'] = 2;
        $loginSuccess = true;
        header("Location: submit.php");
        exit();
    }
    $stmt2->close();

    // Check in 3rd year table
    $stmt3 = $conn->prepare("SELECT * FROM users_3rd_year WHERE username = ? AND password = ?");
    $stmt3->bind_param("ss", $userID, $password);
    $stmt3->execute();
    $result3 = $stmt3->get_result();

    if ($result3 && $result3->num_rows > 0) {
        $_SESSION['userID'] = $userID;
        $_SESSION['year'] = 3;
        $loginSuccess = true;
        header("Location: submit.php");
        exit();
    }
    $stmt3->close();

    if (!$loginSuccess) {
        $error = "Invalid User ID or Password.";
    }

    $conn->close();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        }

        h2 {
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
            text-align: center;
        }

        .link {
            text-align: center;
            margin-top: 20px;
        }

        .link a {
            color: #4CAF50;
            text-decoration: none;
            font-size: 16px;
        }

        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>

        <?php
        if (isset($error)) {
            echo "<p class='error'>$error</p>";
        }
        ?>

        <form method="POST">
            <input type="text" name="userID" placeholder="User ID" class="input-field" required>
            <input type="password" name="password" placeholder="Password" class="input-field" required>
            <button type="submit">Login</button>
        </form>

        <div class="link">
            <p>Admin? <a href="admin_login.php">Go to Admin Panel</a></p>
        </div>
    </div>
</body>
</html>