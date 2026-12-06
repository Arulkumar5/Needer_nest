<?php
/**
 * NEEDERS NEST - Admin Gallery Management API (Admin Role Required)
 * GET  /api/admin/gallery.php
 * POST /api/admin/gallery.php (multipart/form-data or JSON)
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/upload.php';

require_role('admin');
$pdo = get_db();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    try {
        $categories = $pdo->query('SELECT id, name, slug FROM gallery_categories ORDER BY id ASC')->fetchAll();
        $photos = $pdo->query(
            'SELECT gp.*, gc.name AS category_name, gc.slug AS category_slug
             FROM gallery_photos gp
             INNER JOIN gallery_categories gc ON gc.id = gp.category_id
             ORDER BY gp.id DESC'
        )->fetchAll();

        json_response(['ok' => true, 'categories' => $categories, 'photos' => $photos]);
    } catch (Throwable $e) {
        json_response(['ok' => false, 'error' => 'Failed to load gallery items.'], 500);
    }
}

$data = require_post_with_csrf();
$action = clean_str($data['action'] ?? '', 30);

try {
    if ($action === 'add_category') {
        $name = clean_str($data['name'] ?? '', 100);
        if ($name === '') {
            json_response(['ok' => false, 'error' => 'Category name is required.'], 422);
        }
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-')) ?: 'category';
        $stmt = $pdo->prepare('INSERT INTO gallery_categories (name, slug) VALUES (?, ?)');
        $stmt->execute([$name, $slug]);
        json_response([
            'ok'       => true,
            'category' => ['id' => (int) $pdo->lastInsertId(), 'name' => $name, 'slug' => $slug],
            'message'  => 'Gallery category added!',
        ], 201);
    }

    if ($action === 'upload') {
        $title       = clean_str($data['title'] ?? '', 180);
        $description = clean_str($data['description'] ?? '', 2000);
        $location    = clean_str($data['location'] ?? '', 160);
        $eventDate   = clean_str($data['event_date'] ?? '', 20) ?: null;
        $categoryId  = (int) ($data['category_id'] ?? 0);
        $visibility  = ($data['visibility_status'] ?? 'published') === 'unpublished' ? 'unpublished' : 'published';

        if ($title === '' || $categoryId <= 0) {
            json_response(['ok' => false, 'error' => 'Photo title and category are required.'], 422);
        }

        if (empty($_FILES['photos'])) {
            json_response(['ok' => false, 'error' => 'Please select at least one photo to upload.'], 422);
        }

        $files = $_FILES['photos'];
        $names = is_array($files['name']) ? $files['name'] : [$files['name']];
        $types = is_array($files['type']) ? $files['type'] : [$files['type']];
        $tmps  = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
        $errs  = is_array($files['error']) ? $files['error'] : [$files['error']];
        $sizes = is_array($files['size']) ? $files['size'] : [$files['size']];

        $uploadedIds = [];
        $ins = $pdo->prepare(
            'INSERT INTO gallery_photos (title, description, image_path, location, event_date, category_id, visibility_status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($names as $i => $n) {
            $singleFile = [
                'name'     => $names[$i],
                'type'     => $types[$i],
                'tmp_name' => $tmps[$i],
                'error'    => $errs[$i],
                'size'     => $sizes[$i],
            ];
            $saved = validate_and_save_upload($singleFile, 'gallery', 5242880); // up to 5MB
            if (!$saved['ok']) {
                json_response(['ok' => false, 'error' => $saved['error']], 422);
            }
            $ins->execute([
                $title,
                $description !== '' ? $description : null,
                $saved['path'],
                $location !== '' ? $location : null,
                $eventDate,
                $categoryId,
                $visibility,
            ]);
            $uploadedIds[] = (int) $pdo->lastInsertId();
        }

        json_response([
            'ok'      => true,
            'ids'     => $uploadedIds,
            'message' => count($uploadedIds) . ' photo(s) uploaded successfully!',
        ], 201);
    }

    if ($action === 'edit') {
        $id          = (int) ($data['id'] ?? 0);
        $title       = clean_str($data['title'] ?? '', 180);
        $description = clean_str($data['description'] ?? '', 2000);
        $location    = clean_str($data['location'] ?? '', 160);
        $eventDate   = clean_str($data['event_date'] ?? '', 20) ?: null;
        $categoryId  = (int) ($data['category_id'] ?? 0);
        $visibility  = ($data['visibility_status'] ?? 'published') === 'unpublished' ? 'unpublished' : 'published';

        if ($id <= 0 || $title === '' || $categoryId <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid photo details.'], 422);
        }

        $upd = $pdo->prepare(
            'UPDATE gallery_photos
             SET title = ?, description = ?, location = ?, event_date = ?, category_id = ?, visibility_status = ?
             WHERE id = ?'
        );
        $upd->execute([$title, $description ?: null, $location ?: null, $eventDate, $categoryId, $visibility, $id]);
        json_response(['ok' => true, 'message' => 'Photo details updated!']);
    }

    if ($action === 'toggle_visibility') {
        $id = (int) ($data['id'] ?? 0);
        if ($id <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid photo ID.'], 422);
        }
        $pdo->prepare(
            "UPDATE gallery_photos
             SET visibility_status = IF(visibility_status = 'published', 'unpublished', 'published')
             WHERE id = ?"
        )->execute([$id]);
        json_response(['ok' => true, 'message' => 'Photo visibility updated!']);
    }

    if ($action === 'delete') {
        $id = (int) ($data['id'] ?? 0);
        if ($id <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid photo ID.'], 422);
        }
        $rowStmt = $pdo->prepare('SELECT image_path FROM gallery_photos WHERE id = ? LIMIT 1');
        $rowStmt->execute([$id]);
        $row = $rowStmt->fetch();

        $pdo->prepare('DELETE FROM gallery_photos WHERE id = ?')->execute([$id]);

        if ($row && !empty($row['image_path'])) {
            $fullPath = realpath(__DIR__ . '/../../' . $row['image_path']);
            $uploadsBase = realpath(__DIR__ . '/../../uploads');
            if ($fullPath && $uploadsBase && str_starts_with($fullPath, $uploadsBase) && is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
        json_response(['ok' => true, 'message' => 'Photo deleted permanently.']);
    }

    json_response(['ok' => false, 'error' => 'Unknown gallery action.'], 400);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Gallery operation failed.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
