
<?php
require __DIR__ . '/connect.php';
require __DIR__. '/auth_check.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php#courses');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        // Delete the image after the database record is deleted.
        if (!empty($course['image'])) {
            $path = __DIR__ . '/uploads/'
                . basename($course['image']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php#courses');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may have linked resources.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Learning Management System</h1>
        <p>Delete a course</p>
    </header>
    <nav><a class="back-link" href="index.php#courses">← Back to courses</a></nav>
    <main class="form-main">
        <section class="content form-panel">
            <h2>Delete course</h2>
            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <p>Are you sure you want to delete <strong><?= htmlspecialchars($course['title']) ?></strong>?</p>
            <form method="post" class="confirm-actions">
                <button type="submit">Yes, delete</button>
                <a class="cancel-link" href="index.php#courses">Cancel</a>
            </form>
        </section>
    </main>
    <footer id="contact">
        <p>&copy; 2026 Learning Management System. All rights reserved.</p>
        <p>Email: lms@example.com</p>
    </footer>
</body>
</html>
