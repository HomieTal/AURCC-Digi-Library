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
    // Collect form data
    $register_number = $_POST['register_number'];
    $password = $_POST['password'];

    // Prepare SQL query to get the user from the student table
    $sql = "SELECT * FROM student WHERE register_number = ?"; // Using prepared statements to avoid SQL injection

    // Prepare statement
    if ($stmt = $conn->prepare($sql)) {
        // Bind the parameter
        $stmt->bind_param("s", $register_number); // "s" means string (for register_number)

        // Execute the query
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();
        $user = $result->fetch_assoc(); // Fetch the user data

        // Check if user is found and password is correct
        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['register_number'] = $user['register_number'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['department'] = $user['department']; // Get the department from the student table
            $_SESSION['batch_number'] = $user['batch_number']; // Optional: Store batch_number in session

            // Redirect to student home page
            header('Location: student_home.php');
            exit();
        } else {
            // Invalid credentials
            header("Location: login_error.html");
            exit();
        }
    } else {
        // Handle the error if the prepared statement failed
        echo "Error preparing the query.";
        exit();
    }
}
?>
