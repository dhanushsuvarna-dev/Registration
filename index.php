<?php
$errors = isset($_GET['error']) ? json_decode(base64_decode($_GET['error']), true) : [];
$old = isset($_GET['old']) ? json_decode(base64_decode($_GET['old']), true) : [];
$success = isset($_GET['success']);
function val($key, $old) { return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Registration</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <section class="card">
      <header>
        <h1>Student Registration</h1>
        <p>Create your student account</p>
      </header>

      <?php if ($success): ?>
        <div class="alert success" role="status">Registration submitted successfully.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert error" role="alert">
          <strong>Please correct the following:</strong>
          <ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <form id="registrationForm" action="process.php" method="post" novalidate>
        <div class="grid">
          <div class="field">
            <label for="fullName">Full Name *</label>
            <input id="fullName" name="fullName" value="<?= val('fullName', $old) ?>" required>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="usn">USN *</label>
            <input id="usn" name="usn" value="<?= val('usn', $old) ?>" required>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="email">Email Address *</label>
            <input id="email" name="email" type="email" value="<?= val('email', $old) ?>" required>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="phone">Phone Number *</label>
            <input id="phone" name="phone" type="tel" value="<?= val('phone', $old) ?>" required>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="dob">Date of Birth *</label>
            <input id="dob" name="dob" type="date" value="<?= val('dob', $old) ?>" required>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="gender">Gender *</label>
            <select id="gender" name="gender" required>
              <option value="">Select gender</option>
              <?php foreach (['Male','Female','Other'] as $option): ?>
                <option <?= (($old['gender'] ?? '') === $option) ? 'selected' : '' ?>><?= $option ?></option>
              <?php endforeach; ?>
            </select>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="department">Department *</label>
            <select id="department" name="department" required>
              <option value="">Select department</option>
              <?php foreach (['Computer Science','Information Technology','Business Administration','Engineering','Arts'] as $option): ?>
                <option <?= (($old['department'] ?? '') === $option) ? 'selected' : '' ?>><?= $option ?></option>
              <?php endforeach; ?>
            </select>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="semester">Semester *</label>
            <select id="semester" name="semester" required>
              <option value="">Select semester</option>
              <?php foreach (range(1, 8) as $option): ?>
                <option value="<?= $option ?>" <?= (($old['semester'] ?? '') == $option) ? 'selected' : '' ?>>Semester <?= $option ?></option>
              <?php endforeach; ?>
            </select>
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="password">Password *</label>
            <input id="password" name="password" type="password" required minlength="6">
            <small class="field-error"></small>
          </div>
          <div class="field">
            <label for="confirmPassword">Confirm Password *</label>
            <input id="confirmPassword" name="confirmPassword" type="password" required>
            <small class="field-error"></small>
          </div>
        </div>

        <div class="field address">
          <label for="address">Address *</label>
          <textarea id="address" name="address" rows="3" required><?= val('address', $old) ?></textarea>
          <small class="field-error"></small>
        </div>

        <label class="terms">
          <input id="terms" name="terms" type="checkbox" required>
          I agree to the terms and conditions *
        </label>
        <small class="field-error terms-error"></small>

        <button type="submit">Register Student</button>
      </form>
    </section>
  </main>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
