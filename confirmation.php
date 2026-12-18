<?php
session_start();
$student = $_SESSION['registeredStudent'] ?? null;

if (!$student) {
    header('Location: index.php');
    exit;
}

function safe($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration Successful</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container confirmation-container">
    <section class="card confirmation-card">
      <div class="success-icon" aria-label="Success">&#10003;</div>
      <h1>Registration Successful!</h1>
      <p class="success-subtitle">Your registration has been submitted successfully.</p>

      <h2>Registered Student Details</h2>
      <table class="details-table">
        <tbody>
          <tr><th>Full Name</th><td><?= safe($student['fullName']) ?></td></tr>
          <tr><th>USN</th><td><?= safe($student['usn']) ?></td></tr>
          <tr><th>Email Address</th><td><?= safe($student['email']) ?></td></tr>
          <tr><th>Phone Number</th><td><?= safe($student['phone']) ?></td></tr>
          <tr><th>Date of Birth</th><td><?= safe($student['dob']) ?></td></tr>
          <tr><th>Gender</th><td><?= safe($student['gender']) ?></td></tr>
          <tr><th>Department</th><td><?= safe($student['department']) ?></td></tr>
          <tr><th>Semester</th><td><?= safe($student['semester']) ?></td></tr>
          <tr><th>Address</th><td><?= safe($student['address']) ?></td></tr>
        </tbody>
      </table>

      <div class="confirmation-actions">
        <a class="button secondary" href="index.php">Register Another Student</a>
        <button type="button" class="print-button" onclick="window.print()">Print Details</button>
      </div>
    </section>
  </main>
</body>
</html>
