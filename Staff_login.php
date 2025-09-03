<?php
session_start(); // Start the session

// Database connection parameters
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'aurcc_library_db';

// Create a connection using mysqli
$conn = new mysqli($host, $user, $pass, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set the character set to utf8mb4
$conn->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect login input
    $login_id = trim($_POST['staff_id'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check if inputs are provided
    if (empty($login_id) || empty($password)) {
        header("Location: login_error.html"); // Redirect to an error page
        exit();
    }

    // Prepare SQL query to get the staff using staff_id or email
    $sql = "SELECT id, staff_id, name, email, password, department FROM staffs WHERE staff_id = ? OR email = ? LIMIT 1";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters (login_id for both staff_id and email)
        $stmt->bind_param("ss", $login_id, $login_id);

        // Execute the query
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Check if user exists and password is correct
        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['staff_id'] = $user['staff_id'];
            $_SESSION['staff_name'] = $user['name'];
            $_SESSION['staff_email'] = $user['email'];
            $_SESSION['staff_dept'] = $user['department'];

            // Redirect to staff dashboard or home page
            header("Location: staff_home.php");
            exit();
        } else {
            // Invalid credentials
            header("Location: login_error.html");
            exit();
        }
    } else {
        // Handle query preparation error
        echo "Error preparing the query.";
        exit();
    }
}
?>
