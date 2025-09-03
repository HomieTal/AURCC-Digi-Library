<?php
$host = 'localhost';
$dbname = 'aurcc_library_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set department to CSE directly
    $selectedDept = 'CSE';

    // Query for only CSE events
    $stmt = $conn->prepare("SELECT * FROM event WHERE department = ?");
    $stmt->execute([$selectedDept]);

    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CSE Events</title>

</head>
<body>
  <div class="wrapper">
    <h1>CSE Event Listings</h1>

    <div>
        <h4>Events</h4>
    </div>

    <?php if (count($events) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Event Name</th>
            <th>Message</th>
            <th>Department</th>
            <th>File</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($events as $event): ?>
            <tr>
              <td><?= htmlspecialchars($event['event_name']) ?></td>
              <td><?= htmlspecialchars($event['message']) ?></td>
              <td><?= htmlspecialchars($event['department']) ?></td>
              <td>
                <?php if (!empty($event['event_docx'])): ?>
                  <a href="<?= htmlspecialchars($event['event_docx']) ?>" target="_blank">View</a>
                <?php else: ?>
                  No File
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No events found for the CSE department.</p>
    <?php endif; ?>
  </div>
</body>
</html>
