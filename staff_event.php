<?php
$host = 'localhost';
$dbname = 'aurcc_library_db';
$username = 'root';
$password = '';

$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_event'])) {
    $event_name = $_POST['event_name'];
    $message = $_POST['message'];
    $department = $_POST['department'];
    $file_path = '';

    if (isset($_FILES['event_docx']) && $_FILES['event_docx']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['event_docx']['tmp_name'];
        $file_name = basename($_FILES['event_docx']['name']);
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . $file_name;
        move_uploaded_file($file_tmp, $file_path);
    }

    $stmt = $conn->prepare("INSERT INTO event (event_name, message, department, event_docx) VALUES (?, ?, ?, ?)");
    $stmt->execute([$event_name, $message, $department, $file_path]);
    $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Fantasy Event</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(120deg, #6a11cb 0%, #2575fc 100%);
      color: #fff;
      margin: 0;
      padding: 2rem;
    }
    .event-container {
      background-color: rgba(255, 255, 255, 0.1);
      padding: 2rem;
      border-radius: 16px;
      box-shadow: 0 0 30px rgba(0,0,0,0.3);
      max-width: 600px;
      margin: auto;
      animation: fadeIn 0.8s ease;
    }
    h1 {
      text-align: center;
      font-size: 2rem;
    }
    label {
      display: block;
      margin-top: 1rem;
    }
    input, select, textarea {
      width: 100%;
      padding: 0.7rem;
      border-radius: 8px;
      border: none;
      margin-top: 0.3rem;
      font-size: 1rem;
      transition: all 0.3s ease;
    }
    input[type="submit"] {
      background-color: #ff9a9e;
      background-image: linear-gradient(120deg, #ff9a9e 0%, #fad0c4 100%);
      cursor: pointer;
      font-weight: bold;
      color: #222;
    }
    input[type="submit"]:hover {
      transform: scale(1.05);
    }
    .event-list {
      margin-top: 2rem;
      background-color: rgba(255,255,255,0.15);
      padding: 1rem;
      border-radius: 12px;
    }
    .event-item {
      padding: 0.8rem;
      border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="event-container">
    <h1>Create Your Event</h1>
    <form method="POST" enctype="multipart/form-data">
      <label>Event Name</label>
      <input type="text" name="event_name" required>

      <label>Message</label>
      <textarea name="message" rows="4" required></textarea>

      <label>Department</label>
      <select name="department" required>
        <option value="">Select Department</option>
        <option value="CSE">CSE</option>
        <option value="AIDS">AIDS</option>
        <option value="ECE">ECE</option>
        <option value="EEE">EEE</option>
        <option value="MECH">MECH</option>
        <option value="CIVIL">General</option>
      </select>

      <label>Upload File</label>
      <input type="file" name="event_docx">

      <input type="submit" name="submit_event" value="Submit Event">
    </form>

    <?php if ($success): ?>
      <div class="event-list">
        <h2>Latest Event Uploaded</h2>
        <div class="event-item">
          <strong>Name:</strong> <?= htmlspecialchars($event_name) ?><br>
          <strong>Message:</strong> <?= htmlspecialchars($message) ?><br>
          <strong>Department:</strong> <?= htmlspecialchars($department) ?><br>
          <?php if ($file_path): ?>
            <strong>File:</strong> <a style="color:#fff;" href="<?= $file_path ?>" target="_blank">View File</a>
          <?php else: ?>
            <strong>File:</strong> No File Uploaded
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
