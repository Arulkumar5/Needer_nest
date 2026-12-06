<?php
/**
 * NEEDERS NEST - Public Gallery Photos & Categories API
 * GET /api/gallery/list.php?cat=slug
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/db.php';

$catSlug = clean_str($_GET['cat'] ?? 'all', 120);

try {
    $pdo = get_db();

    $categories = $pdo->query('SELECT id, name, slug FROM gallery_categories ORDER BY id ASC')->fetchAll();

    $where = ["gp.visibility_status = 'published'"];
    $params = [];
    if ($catSlug !== '' && $catSlug !== 'all') {
        $where[] = 'gc.slug = ?';
        $params[] = $catSlug;
    }

    $sql = '
        SELECT
            gp.id,
            gp.title,
            gp.description,
            gp.image_path,
            gp.location,
            gp.event_date,
            gp.category_id,
            gp.created_at,
            gc.name AS category_name,
            gc.slug AS category_slug
        FROM gallery_photos gp
        INNER JOIN gallery_categories gc ON gc.id = gp.category_id
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY COALESCE(gp.event_date, DATE(gp.created_at)) DESC, gp.id DESC
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $photos = $stmt->fetchAll();

    json_response([
        'ok'         => true,
        'categories' => $categories,
        'photos'     => $photos,
    ]);
} catch (Throwable $e) {
    $msg = APP_ENV === 'local' ? $e->getMessage() : 'Failed to load gallery.';
    json_response(['ok' => false, 'error' => $msg], 500);
}
