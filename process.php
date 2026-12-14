<?php
function getPost($key) {
    return trim($_POST[$key] ?? '');
}

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('405 - Method Not Allowed. Please submit the registration form.');
}

$fullName = getPost('fullName');
$email    = getPost('email');
$phone    = getPost('phone');
$usn      = strtoupper(getPost('usn'));
$gender   = getPost('gender');
$course   = getPost('course');
$semester = getPost('semester');
$address  = getPost('address');
$terms    = getPost('terms');

$errors = [];
if (strlen($fullName) < 3) {
    $errors[] = 'Full name must contain at least 3 characters.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

$phoneClean = preg_replace('/[\s\-()]/', '', $phone);

if (!preg_match('/^(\+91|0)?[6-9]\d{9}$/', $phoneClean)) {
    $errors[] = 'Please enter a valid Indian mobile number.';
}

if (!preg_match('/^[1-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $usn)) {
    $errors[] = 'Invalid USN format. Expected format: 1BI24CS001.';
}

if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Please select a valid gender.';
}

$courses = [
    'B.E. Computer Science',
    'B.E. Information Science',
    'B.E. Electronics',
    'B.E. Mechanical',
    'B.E. Civil',
    'MBA', 'MCA', 'M.Tech'
];

if (!in_array($course, $courses, true)) {
    $errors[] = 'Please select a valid course.';
}

if (!in_array($semester, ['1','2','3','4','5','6','7','8'], true)) {
    $errors[] = 'Please select a valid semester.';
}

if ($terms !== 'accepted') {
    $errors[] = 'You must accept the terms and conditions.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= empty($errors) ? 'Registration Successful' : 'Validation Failed' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="result-container">
    <?php if ($errors): ?>
        <div class="result-header error-header">
            <h1>Registration Failed</h1>
            <p>Please correct the following issues</p>
        </div>

        <div class="result-body">
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <a href="index.html" class="back-link">← Back to Registration Form</a>
        </div>

    <?php else: ?>
        <div class="result-header">
            <h1>Registration Successful</h1>
            <p>Your details have been received</p>
        </div>
        <div class="result-body">
            <table class="result-table">
                <?php
                $details = [
                    'Full Name' => $fullName,
                    'Email' => $email,
                    'Phone' => $phone,
                    'USN' => $usn,
                    'Gender' => $gender,
                    'Course' => $course,
                    'Semester' => $semester,
                    'Address' => $address !== '' ? nl2br(h($address)) : '<em>Not provided</em>',
                    'Terms Accepted' => 'Yes'
                ];
                foreach ($details as $label => $value):
                ?>
                    <tr>
                        <th><?= h($label) ?></th>
                        <td><?= $label === 'Address' ? $value : h($value) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <a href="index.html" class="back-link">← Register Another Student</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
