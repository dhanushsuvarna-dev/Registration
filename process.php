<?php
session_start();
$errors = [];

$fullName = trim($_POST['fullName'] ?? '');
$usn = trim($_POST['usn'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$dob = trim($_POST['dob'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$department = trim($_POST['department'] ?? '');
$semester = trim($_POST['semester'] ?? '');
$address = trim($_POST['address'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';
$terms = isset($_POST['terms']);

$allowedGenders = ['Male', 'Female', 'Other'];
$allowedDepartments = ['Computer Science', 'Information Technology', 'Business Administration', 'Engineering', 'Arts'];

if ($fullName === '') $errors['fullName'] = 'Full name is required.';
elseif (strlen($fullName) < 3) $errors['fullName'] = 'Full name must be at least 3 characters.';
if ($usn === '') $errors['usn'] = 'USN is required.';
elseif (strlen($usn) < 4) $errors['usn'] = 'Enter a valid USN.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
if (!preg_match('/^[0-9\s+\-()]{7,15}$/', $phone)) $errors['phone'] = 'Enter a valid phone number.';
if ($dob === '') $errors['dob'] = 'Date of birth is required.';
elseif (strtotime($dob) === false || strtotime($dob) >= strtotime('today')) $errors['dob'] = 'Enter a valid past date of birth.';
if (!in_array($gender, $allowedGenders, true)) $errors['gender'] = 'Please select a gender.';
if (!in_array($department, $allowedDepartments, true)) $errors['department'] = 'Please select a department.';
if (!preg_match('/^[1-8]$/', $semester)) $errors['semester'] = 'Please select a valid semester.';
if (strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
elseif ($password !== $confirmPassword) $errors['confirmPassword'] = 'Passwords do not match.';
if (strlen($address) < 10) $errors['address'] = 'Address must be at least 10 characters.';
if (!$terms) $errors['terms'] = 'You must accept the terms and conditions.';

$old = compact('fullName', 'usn', 'email', 'phone', 'dob', 'gender', 'department', 'semester', 'address');
$query = '';
if ($errors) {
    $query = '?error=' . urlencode(base64_encode(json_encode(array_values($errors)))) .
             '&old=' . urlencode(base64_encode(json_encode($old)));
} else {
    $_SESSION['registeredStudent'] = [
        'fullName' => $fullName,
        'usn' => $usn,
        'email' => $email,
        'phone' => $phone,
        'dob' => $dob,
        'gender' => $gender,
        'department' => $department,
        'semester' => $semester,
        'address' => $address
    ];
    unset($_SESSION['registeredStudentQuery']);
    header('Location: confirmation.php');
    exit;
}

header('Location: index.php' . $query);
exit;
