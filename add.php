
<?php
require __DIR__ . '/connect.php';
require __DIR__. '/auth_check.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = '';
$description = '';
$categoryId = '';
$alt = '';
$level = '';
$duration = '';
$link = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $alt = trim($_POST['alt'] ?? '');
    $level = trim($_POST['course_level'] ?? '');
    $duration = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $link = trim($_POST['course_link'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be no longer than 150 characters.';
    }

    if ($categoryId === false || $categoryId < 1) {
        $errors[] = 'Please choose a valid category.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM course_categories WHERE category_id = :id');
        $check->execute(['id' => $categoryId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing category.';
        }
    }

    if (mb_strlen($alt) > 150 || mb_strlen($level) > 50 || mb_strlen($link) > 255) {
        $errors[] = 'One or more fields exceed the column length.';
    }

    if ($duration === false || $duration < 1) {
        $errors[] = 'Duration must be a whole number greater than zero.';
    }

    if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid course link.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate the uploaded file.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when validation passes.
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadDirectory = __DIR__ . '/uploads/';

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
            $errors[] = 'The upload directory could not be created.';
            $imageFile = null;
        } else {
            $uploadedPath = $uploadDirectory . $imageFile;

            if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
                $errors[] = 'The image could not be saved.';
                $imageFile = null;
                $uploadedPath = null;
            }
        }
    }

    // 3. Save the course to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (category_id, title, description, image, alt, course_level, duration_weeks, course_link)
                 VALUES (:category, :title, :description, :image, :alt, :level, :duration, :link)'
            );

            $stmt->execute([
                'category' => $categoryId,
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt' => $alt,
                'level' => $level,
                'duration' => $duration,
                'link' => $link,
            ]);

            header('Location: index.php#courses');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$categories = $pdo->query('SELECT category_id, category_name FROM course_categories ORDER BY category_name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Learning Management System</h1>
        <p>Add a course</p>
    </header>
    <nav><a class="back-link" href="index.php#courses">← Back to courses</a></nav>
    <main class="form-main">
        <section class="content form-panel">
            <h2>Add course</h2>
            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data" class="resource-form">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" maxlength="150" value="<?= htmlspecialchars($title) ?>">

                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">-- Choose a category --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['category_id'] ?>" <?= (int) $category['category_id'] === $categoryId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5"><?= htmlspecialchars($description) ?></textarea>

                <label for="alt">Image alt text</label>
                <input type="text" id="alt" name="alt" maxlength="150" value="<?= htmlspecialchars($alt) ?>">

                <label for="course_level">Level</label>
                <input type="text" id="course_level" name="course_level" maxlength="50" value="<?= htmlspecialchars($level) ?>">

                <label for="duration_weeks">Duration (weeks)</label>
                <input type="number" id="duration_weeks" name="duration_weeks" min="1" step="1" value="<?= htmlspecialchars((string) $duration) ?>">

                <label for="course_link">Course link</label>
                <input type="url" id="course_link" name="course_link" maxlength="255" value="<?= htmlspecialchars($link) ?>">

                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <button type="submit">Add course</button>
            </form>
        </section>
    </main>
    <footer id="contact">
        <p>&copy; 2026 Learning Management System. All rights reserved.</p>
        <p>Email: lms@example.com</p>
    </footer>
</body>
</html>
