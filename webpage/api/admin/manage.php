<?php
/**
 * NEEDERS NEST - Admin Management Operations (Admin Role Required)
 * POST /api/admin/manage.php
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

$data = require_post_with_csrf();
$admin = require_role('admin');
$action = clean_str($data['action'] ?? '', 40);

try {
    $pdo = get_db();

    switch ($action) {
        case 'save_announcement':
            $title = clean_str($data['title'] ?? '', 180);
            $content = clean_str($data['content'] ?? '', 2000);
            $audience = clean_str($data['audience'] ?? 'All Students', 80);
            if ($title === '' || $content === '') {
                json_response(['ok' => false, 'error' => 'Title and content are required.'], 422);
            }
            $stmt = $pdo->prepare('INSERT INTO announcements (title, content, audience, is_published, created_by) VALUES (?, ?, ?, 1, ?)');
            $stmt->execute([$title, $content, $audience, (int) $admin['id']]);
            json_response(['ok' => true, 'message' => 'Announcement published!']);

        case 'delete_announcement':
            $id = (int) ($data['id'] ?? 0);
            $pdo->prepare('DELETE FROM announcements WHERE id = ?')->execute([$id]);
            json_response(['ok' => true, 'message' => 'Announcement deleted.']);

        case 'save_trainer':
            $name = clean_str($data['full_name'] ?? '', 120);
            $designation = clean_str($data['designation'] ?? '', 160);
            $qualification = clean_str($data['qualification'] ?? '', 120);
            $specialization = clean_str($data['specialization'] ?? '', 200);
            if ($name === '' || $designation === '') {
                json_response(['ok' => false, 'error' => 'Trainer name and designation are required.'], 422);
            }
            $stmt = $pdo->prepare(
                'INSERT INTO trainers (full_name, designation, qualification, specialization, is_active) VALUES (?, ?, ?, ?, 1)'
            );
            $stmt->execute([$name, $designation, $qualification ?: null, $specialization ?: null]);
            json_response(['ok' => true, 'message' => 'Trainer saved!']);

        case 'save_batch':
            $courseId = (int) ($data['course_id'] ?? 0);
            $trainerId = !empty($data['trainer_id']) ? (int) $data['trainer_id'] : null;
            $batchName = clean_str($data['batch_name'] ?? '', 140);
            $startDate = clean_str($data['start_date'] ?? '', 20) ?: null;
            $status = in_array($data['status'] ?? '', ['upcoming', 'ongoing', 'completed'], true) ? $data['status'] : 'upcoming';
            if ($courseId <= 0 || $batchName === '') {
                json_response(['ok' => false, 'error' => 'Course and batch name are required.'], 422);
            }
            $stmt = $pdo->prepare('INSERT INTO batches (course_id, trainer_id, batch_name, start_date, status) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$courseId, $trainerId, $batchName, $startDate, $status]);
            json_response(['ok' => true, 'message' => 'Batch saved!']);

        case 'save_class':
            $batchId = (int) ($data['batch_id'] ?? 0);
            $title = clean_str($data['title'] ?? '', 160);
            $date = clean_str($data['class_date'] ?? '', 20);
            $time = clean_str($data['start_time'] ?? '18:00:00', 20);
            $link = clean_str($data['meeting_link'] ?? '', 255) ?: null;
            if ($batchId <= 0 || $title === '' || $date === '') {
                json_response(['ok' => false, 'error' => 'Batch, class title, and date are required.'], 422);
            }
            $stmt = $pdo->prepare('INSERT INTO classes (batch_id, title, class_date, start_time, meeting_link) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$batchId, $title, $date, $time, $link]);
            json_response(['ok' => true, 'message' => 'Class scheduled!']);

        case 'update_payment_status':
            $id = (int) ($data['id'] ?? 0);
            $status = clean_str($data['status'] ?? '', 20);
            if ($id <= 0 || !in_array($status, ['pending', 'paid', 'failed', 'refunded'], true)) {
                json_response(['ok' => false, 'error' => 'Invalid payment update.'], 422);
            }
            $stmt = $pdo->prepare('UPDATE payments SET payment_status = ?, paid_at = IF(? = "paid", NOW(), paid_at) WHERE id = ?');
            $stmt->execute([$status, $status, $id]);
            json_response(['ok' => true, 'message' => 'Payment status updated!']);

        case 'update_student_status':
            $id = (int) ($data['id'] ?? 0);
            $status = clean_str($data['status'] ?? '', 20);
            if ($id <= 0 || !in_array($status, ['active', 'pending', 'inactive'], true)) {
                json_response(['ok' => false, 'error' => 'Invalid status.'], 422);
            }
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'student'");
            $stmt->execute([$status, $id]);
            json_response(['ok' => true, 'message' => 'Student status updated!']);

        default:
            json_response(['ok' => false, 'error' => 'Unknown admin action.'], 400);
    }
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Admin operation failed.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
