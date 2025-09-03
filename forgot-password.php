<?php

$email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
echo "Submitted email: " . $email . "<br>";

$pdo = require __DIR__ . "/db.php";

$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 60 * 30); // 30 minutes

$tables = ['student', 'staffs'];
$userFound = false;

foreach ($tables as $table) {
    $sql = "SELECT * FROM $table WHERE LOWER(email) = LOWER(?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "✅ User found in table: $table<br>";
        print_r($user);

        $updateSql = "UPDATE $table
                      SET reset_token_hash = ?,
                          reset_token_expires_at = ?
                      WHERE LOWER(email) = LOWER(?)";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([$token_hash, $expiry, $email]);

        $userFound = true;
        break;
    }
}

if ($userFound) {
    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@example.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";
    $mail->isHTML(true);
    $mail->Body = <<<END
        <p>Click <a href="http://localhost/DigLibrary/reset-password.php?token=$token">here</a> to reset your password.</p>
        <p>This link will expire in 30 minutes.</p>
    END;

    try {
        $mail->send();
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
Swal.fire({
  icon: 'success',
  title: 'Reset link sent!',
  text: 'Check your email to reset your password.',
  confirmButtonColor: '#3085d6'
}).then(() => {
  window.location.href = 'index.php'; // Change to your desired page
});
</script>";

    } catch (Exception $e) {
        echo "<br>❌ Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "❌ No user or staff found with that email.";
}
