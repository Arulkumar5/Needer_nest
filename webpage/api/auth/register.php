<?php
/**
 * NEEDERS NEST - Student Registration Endpoint
 * POST /api/auth/register.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$data = require_post_with_csrf();

$errors = validate_required($data, [
    'firstName'       => 'First Name',
    'lastName'        => 'Last Name',
    'email'           => 'Email Address',
    'mobile'          => 'Mobile Number',
    'userType'        => 'Category',
    'password'        => 'Password',
    'confirmPassword' => 'Confirm Password',
]);

$firstName      = clean_str($data['firstName'] ?? '', 80);
$lastName       = clean_str($data['lastName'] ?? '', 80);
$email          = strtolower(clean_str($data['email'] ?? '', 191));
$mobile         = clean_str($data['mobile'] ?? '', 25);
$userType       = clean_str($data['userType'] ?? 'school', 20);
$password       = (string) ($data['password'] ?? '');
$confirmPass    = (string) ($data['confirmPassword'] ?? '');
$referral       = clean_str($data['referral'] ?? '', 50);
$newsletter     = !empty($data['newsletter']) ? 1 : 0;
$termsAccepted  = !empty($data['terms']);
$selectedCourse = clean_str($data['selectedCourse'] ?? '', 160);

if ($email && !validate_email($email)) {
    $errors['email'] = 'Enter a valid email address.';
}
if ($password !== '' && strlen($password) < 6) {
    $errors['password'] = 'Password must be at least 6 characters.';
}
if ($password !== $confirmPass) {
    $errors['confirmPassword'] = 'Passwords do not match.';
}
if (!$termsAccepted) {
    $errors['terms'] = 'You must agree to the Terms of Service.';
}
$allowedCategories = ['school', 'college', 'adult', 'jobseeker', 'other'];
if (!in_array($userType, $allowedCategories, true)) {
    $userType = 'school';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'error' => 'Please fix the highlighted fields.', 'errors' => $errors], 422);
}

try {
    $pdo = get_db();

    // Prevent duplicate email registration
    $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->execute([$email]);
    if ($check->fetch()) {
        json_response([
            'ok'     => false,
            'error'  => 'An account with this email already exists.',
            'errors' => ['email' => 'This email is already registered. Please sign in.'],
        ], 409);
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $pdo->beginTransaction();

    $insert = $pdo->prepare(
        'INSERT INTO users (first_name, last_name, email, mobile, user_category, password_hash, role, status, referral_code, newsletter_opt_in)
         VALUES (?, ?, ?, ?, ?, ?, "student", "active", ?, ?)'
    );
    $insert->execute([
        $firstName,
        $lastName,
        $email,
        $mobile,
        $userType,
        $passwordHash,
        $referral !== '' ? $referral : null,
        $newsletter,
    ]);

    $userId = (int) $pdo->lastInsertId();

    // Auto-enroll if user came from a course Register button
    if ($selectedCourse !== '') {
        $courseStmt = $pdo->prepare('SELECT id FROM courses WHERE title = ? AND is_available = 1 LIMIT 1');
        $courseStmt->execute([$selectedCourse]);
        $courseRow = $courseStmt->fetch();
        if ($courseRow) {
            $enrollStmt = $pdo->prepare(
                'INSERT IGNORE INTO enrollments (user_id, course_id, selected_category, progress_percent, status)
                 VALUES (?, ?, ?, 0, "active")'
            );
            $enrollStmt->execute([$userId, (int) $courseRow['id'], $userType]);
        }
    }

    $pdo->commit();

    set_authenticated_user([
        'id'            => $userId,
        'first_name'    => $firstName,
        'last_name'     => $lastName,
        'email'         => $email,
        'user_category' => $userType,
        'role'          => 'student',
    ]);

    json_response([
        'ok'       => true,
        'message'  => 'Account created successfully!',
        'redirect' => 'student-dashboard.html',
        'user'     => current_user(),
    ], 201);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Registration failed. Please try again.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
