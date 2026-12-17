<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
    http_response_code(403);
    exit('Your session has expired. Please return to the dashboard and try again.');
}

$action = (string) ($_POST['action'] ?? '');

try {
    $conn = db_connection();

    if ($action === 'delete') {
        $noticeId = filter_var($_POST['notice_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($noticeId === false) {
            throw new InvalidArgumentException('Invalid notice identifier.');
        }

        $statement = $conn->prepare('DELETE FROM notices WHERE id = ?');
        $statement->bind_param('i', $noticeId);
        $statement->execute();
        header('Location: admin_dashboard.php?status=deleted');
        exit;
    }

    if (!in_array($action, ['add', 'update'], true)) {
        throw new InvalidArgumentException('Unsupported action.');
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $category = allowed_category((string) ($_POST['category'] ?? 'General'));
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;

    if ($title === '' || $message === '' || mb_strlen($title) > 255 || mb_strlen($message) > 1000) {
        throw new InvalidArgumentException('Please provide a title and notice content within the allowed limits.');
    }

    $content = sprintf('[%s] %s', $category, $message);

    if ($action === 'add') {
        $statement = $conn->prepare('INSERT INTO notices (title, content, is_pinned) VALUES (?, ?, ?)');
        $statement->bind_param('ssi', $title, $content, $isPinned);
        $statement->execute();
        header('Location: admin_dashboard.php?status=added');
        exit;
    }

    $noticeId = filter_var($_POST['notice_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($noticeId === false) {
        throw new InvalidArgumentException('Invalid notice identifier.');
    }

    $statement = $conn->prepare('UPDATE notices SET title = ?, content = ?, is_pinned = ? WHERE id = ?');
    $statement->bind_param('ssii', $title, $content, $isPinned, $noticeId);
    $statement->execute();
    header('Location: admin_dashboard.php?status=updated');
    exit;
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    exit($exception->getMessage());
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    exit('Unable to update the notice board right now.');
}
