<?php
/**
 * Student Online Registration - Server-side processing
 * Receives POST data, validates, and displays result safely.
 */

// Force display of errors only in development (comment out in pure production)
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// ---- Safe helpers ----
function getPost(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ---- Only accept POST ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Method Not Allowed</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="result-container">
            <div class="result-header error-header">
                <h1>405 – Method Not Allowed</h1>
            </div>
            <div class="result-body">
                <p>This page only accepts form submissions via POST.</p>
                <a class="back-link" href="index.html">← Back to Registration Form</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// ---- Collect & sanitize inputs ----
$fullName  = getPost('fullName');
$email     = getPost('email');
$phone     = getPost('phone');
$usn       = strtoupper(getPost('usn'));
$gender    = getPost('gender');
$course    = getPost('course');
$semester  = getPost('semester');
$address   = getPost('address');
$terms     = getPost('terms');

// ---- Server-side validation ----
$errors = [];

if ($fullName === '' || strlen($fullName) < 3) {
    $errors[] = 'Full name is required and must be at least 3 characters.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

// Phone: 10-digit Indian mobile (optional +91 / 0 prefix)
$phoneClean = preg_replace('/[\s\-()]/', '', $phone);
if ($phone === '' || !preg_match('/^(\+91|0)?[6-9]\d{9}$/', $phoneClean)) {
    $errors[] = 'A valid 10-digit mobile number is required.';
}

// USN: alphanumeric 8-12 characters
if ($usn === '' || !preg_match('/^[A-Z0-9]{8,12}$/', $usn)) {
    $errors[] = 'A valid USN (8-12 alphanumeric characters) is required.';
}

$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Please select a valid gender.';
}

$allowedCourses = [
    'B.E. Computer Science',
    'B.E. Information Science',
    'B.E. Electronics',
    'B.E. Mechanical',
    'B.E. Civil',
    'MBA',
    'MCA',
    'M.Tech'
];
if (!in_array($course, $allowedCourses, true)) {
    $errors[] = 'Please select a valid course.';
}

$allowedSemesters = ['1', '2', '3', '4', '5', '6', '7', '8'];
if (!in_array($semester, $allowedSemesters, true)) {
    $errors[] = 'Please select a valid semester.';
}

if ($terms !== 'accepted') {
    $errors[] = 'You must accept the terms and conditions.';
}

// ---- Render result ----
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($errors) ? 'Registration Successful' : 'Validation Failed'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="result-container">
        <?php if (!empty($errors)): ?>
            <div class="result-header error-header">
                <h1>Registration Failed</h1>
                <p>Please correct the following issues</p>
            </div>
            <div class="result-body">
                <ul class="error-list">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo h($err); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="back-link" href="index.html">← Back to Registration Form</a>
            </div>
        <?php else: ?>
            <div class="result-header">
                <h1>Registration Successful</h1>
                <p>Your details have been received</p>
            </div>
            <div class="result-body">
                <table class="result-table">
                    <tr>
                        <th>Full Name</th>
                        <td><?php echo h($fullName); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo h($email); ?></td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td><?php echo h($phone); ?></td>
                    </tr>
                    <tr>
                        <th>USN</th>
                        <td><?php echo h($usn); ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?php echo h($gender); ?></td>
                    </tr>
                    <tr>
                        <th>Course</th>
                        <td><?php echo h($course); ?></td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td><?php echo h($semester); ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?php echo $address !== '' ? nl2br(h($address)) : '<em>Not provided</em>'; ?></td>
                    </tr>
                    <tr>
                        <th>Terms Accepted</th>
                        <td>Yes</td>
                    </tr>
                </table>
                <a class="back-link" href="index.html">← Register Another Student</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
