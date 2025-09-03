<?php
// Include database connection
include 'db.php';

if (isset($_GET['department']) && isset($_GET['semester'])) {
    $department = $_GET['department'];
    $semester = (int) $_GET['semester'];

    try {
        // Fetch subjects based on department and semester
        $sql = "SELECT * FROM subjects WHERE department = :department AND semester = :semester";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':department', $department);
        $stmt->bindParam(':semester', $semester, PDO::PARAM_INT);
        $stmt->execute();
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Create options for the subjects dropdown
        if ($subjects) {
            foreach ($subjects as $subject) {
                echo "<option value='{$subject['course_code']}'>" . htmlspecialchars($subject['subject_name']) . "</option>";
            }
        } else {
            echo "<option value=''>No subjects available</option>";
        }
    } catch (PDOException $e) {
        echo "<option value=''>Error loading subjects</option>";
    }
}
?>
