<?php
/**
 * NEEDERS NEST - Student Profile Update API (User-Scoped)
 * POST /api/student/profile.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$data = require_post_with_csrf();
$user = require_auth();
$userId = (int) $user['id'];

$errors = validate_required($data, [
    'first_name' => 'First Name',
    'last_name'  => 'Last Name',
    'mobile'     => 'Mobile Number',
]);

$firstName = clean_str($data['first_name'] ?? '', 80);
$lastName  = clean_str($data['last_name'] ?? '', 80);
$mobile    = clean_str($data['mobile'] ?? '', 25);
$category  = clean_str($data['user_category'] ?? 'school', 20);

if (!in_array($category, ['school', 'college', 'adult', 'jobseeker', 'other'], true)) {
    $category = 'school';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'error' => 'Please fill all required fields.', 'errors' => $errors], 422);
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare(
        'UPDATE users SET first_name = ?, last_name = ?, mobile = ?, user_category = ? WHERE id = ?'
    );
    $stmt->execute([$firstName, $lastName, $mobile, $category, $userId]);

    $_SESSION['user']['first_name'] = $firstName;
    $_SESSION['user']['last_name'] = $lastName;
    $_SESSION['user']['user_category'] = $category;

    json_response(['ok' => true, 'message' => 'Profile updated successfully!']);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Failed to update profile.'], 500);
}
