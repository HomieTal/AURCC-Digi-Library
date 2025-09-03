<?php
session_start();

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = $_POST['otp'];
    $stored_otp = $_SESSION['otp'];
    $email = $_SESSION['email'];
    $username = $_SESSION['username'];
    $department = $_SESSION['department'];
    $password = $_SESSION['password']; // Retrieve the password from session

    if ($entered_otp == $stored_otp) {
        // OTP is correct, now insert the user into the database

        // Connect to the database
        $conn = new mysqli("localhost", "root", "", "aurcc_library_db");

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $table = "{$department}_staff";

        // Insert user into the department table
        $sql = "INSERT INTO `$table` (name, email, password, department) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssss", $username, $email, $hashedPassword, $department);
            if ($stmt->execute()) {
                $message = "<p style='color: green;'>Registration successful!</p>";

                // Clear session data
                unset($_SESSION['otp']);
                unset($_SESSION['email']);
                unset($_SESSION['username']);
                unset($_SESSION['department']);
                unset($_SESSION['password']);
            } else {
                $message = "<p style='color: red;'>Registration failed: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } else {
            $message = "<p style='color: red;'>Prepare failed: " . $conn->error . "</p>";
        }

        $conn->close();
    } else {
        $message = "<p style='color: red;'>Invalid OTP. Please try again.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-size: 16px;
            color: #555;
            margin-bottom: 5px;
            display: block;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            margin-top: 20px;
        }
        .message p {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Enter OTP</h2>
        <?php echo $message; ?>
        <form method="POST">
            <label for="otp">Enter OTP:</label>
            <input type="text" name="otp" required><br><br>
            <button type="submit">Verify OTP</button>
        </form>
    </div>
</body>
</html>
