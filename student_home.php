<?php
session_start();

if (!isset($_SESSION['register_number'])) {
    // Redirect to login page if session is not set
    header('Location: login`.php');
    exit();
}

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aurcc_library_db";

try {
    // Connect using PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch logged-in staff's data from unified table
    $stmt = $pdo->prepare("SELECT * FROM student WHERE register_number = :register_number LIMIT 1");
    $stmt->execute(['register_number' => $_SESSION['register_number']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    // Now you can access staff data like $staff['name'], $staff['email'], etc.
    $student_name = $student['name'];
    $student_dept = $student['department'];

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

include 'department_home.php';
exit();
?>