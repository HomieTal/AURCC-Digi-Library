<?php
$token = $_GET["token"] ?? "";

if (!$token) {
    die("Token is required.");
}

$pdo = require __DIR__ . "/db.php";

// Select users with *non-expired* tokens
$sql = "SELECT * FROM student WHERE reset_token_expires_at > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user = null;
foreach ($users as $u) {
    if (password_verify($token, $u['reset_token_hash'])) {
        $user = $u;
        break;
    }
}

if (!$user) {
    die("Invalid or expired token.");
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>

    <h1>Reset Password</h1>

    <form method="post" action="process-reset-password.php">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <label for="password">New password</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Repeat password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button>Send</button>
    </form>

</body>
</html>
