<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include composer autoloader
    require 'vendor/autoload.php';
    try {
        // Create an instance of PHPMailer
        $mail = new PHPMailer(true);
        // Sanitize and validate input data
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
        $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING); // Fixed syntax error
        // Set up email settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'crackudevelopers@gmail.com';  // Your Gmail address
        $mail->Password   = 'fdoe gmkn qifp vlbp';            // Your App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        // Sender info
        $mail->setFrom('crackudevelopers@gmail.com', 'Feedback System');
        // Add recipients
        $mail->addAddress('seissri05640@gmail.com');
        $mail->addAddress('spdmaheshkumar2835@gmail.com'); // Second recipient
        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'New Feedback: ' . $subject;
        $mail->Body    = "
            <h2>New Feedback Received</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong><br>{$message}</p>
        ";
        $mail->AltBody = "New Feedback\nName: {$name}\nEmail: {$email}\nSubject: {$subject}\nMessage: {$message}";
        // Send the email
        $mail->send();
        // Return JSON success response
        echo json_encode(['status' => 'success', 'message' => 'Feedback sent successfully']);
    } catch (Exception $e) {
        // Return JSON error response with error details
        echo json_encode(['status' => 'error', 'message' => 'Mail could not be sent. Error: ' . $mail->ErrorInfo]);
    }
    exit; // Ensure script execution stops here
} else {
    // Return JSON error response for invalid requests
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
