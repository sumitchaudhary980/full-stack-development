
<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/session_config.php';
require __DIR__ . '/functions.php';

$isLoggedIn = isset($_SESSION['user_id']);

$categories = $pdo->query('SELECT category_id, category_name FROM course_categories ORDER BY category_name')->fetchAll();

$stmt = $pdo->prepare(
    'SELECT c.title, c.description, c.image, c.alt, c.course_link, cc.category_name
     FROM courses c
     INNER JOIN course_categories cc ON c.category_id = cc.category_id
     WHERE c.course_level = :level
     ORDER BY c.course_id DESC'
);
$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

$search = trim($_GET['q'] ?? '');
$categoryId = filter_var($_GET['category'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($categoryId !== false && $categoryId > 0) {
    $where[] = 'c.category_id = :category';
    $params['category'] = $categoryId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses c INNER JOIN course_categories cc ON c.category_id = cc.category_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT c.course_id, c.title, c.description, c.image, c.alt,
            c.course_level, c.duration_weeks, c.course_link, cc.category_name'
    . $fromSql . $whereSql
    . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$allCourses = $pdo->query('SELECT title, duration_weeks FROM courses ORDER BY course_id DESC')->fetchAll();

$totalWeeks = 0;
foreach ($allCourses as $course) {
    $totalWeeks += (int) $course['duration_weeks'];
}

$resources = $pdo->query(
    'SELECT r.title, r.resource_type, r.resource_link, c.title AS course_title
     FROM resources r
     INNER JOIN courses c ON r.course_id = c.course_id
     ORDER BY r.resource_id DESC'
)->fetchAll();

$announcements = $pdo->query(
    'SELECT title, message, announcement_date
     FROM announcements
     ORDER BY announcement_date DESC, announcement_id DESC'
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Learning Management System</h1>
        <p>Your place to learn, grow and explore new things.</p>
    </header>

    <nav>
        <div class="menu-icon" onclick="toggleMenu()">&#9776;</div>

        <ul id="nav-menu">
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#beginner">Beginner Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#contact">Contact</a></li>

            <?php if ($isLoggedIn): ?>
                <li>
                    <span>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                </li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="add.php">Add Course</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main id="home">

        <section class="content">

            <section class="welcome">
                <h2>Welcome to Student Learning Hub!</h2>

                <p>
                    Welcome to our learning platform. Here students can
                    explore different subjects, access study materials,
                    watch tutorials and improve their knowledge.
                </p>

                <a href="#courses" class="explore-btn">Explore Courses</a>
            </section>

            <section id="courses">

                <h2>Our Available Courses</h2>
                <p>Choose a course and start learning something new.</p>

                <form class="search-form" method="get" action="index.php#courses">

                    <label for="search">Search</label>

                    <input
                        type="search"
                        id="search"
                        name="q"
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <label for="category">Category</label>

                    <select id="category" name="category">

                        <option value="">All categories</option>

                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= (int) $category['category_id'] ?>"
                                <?= (int) $category['category_id'] === $categoryId ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($category['category_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php#courses">Reset</a>

                </form>

                <?php if ($isLoggedIn): ?>
                    <a class="explore-btn" href="add.php">Add Course</a>
                <?php endif; ?>

                <div class="course-container">

                    <?php if (!$courses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($courses as $course): ?>

                        <article class="course">

                            <?php if (!empty($course['image'])): ?>

                                <figure>
                                    <img
                                        src="uploads/<?= htmlspecialchars($course['image']) ?>"
                                        alt="<?= htmlspecialchars($course['alt'] ?? $course['title']) ?>"
                                    >

                                    <figcaption>
                                        <?= htmlspecialchars($course['category_name']) ?>
                                    </figcaption>
                                </figure>

                            <?php else: ?>

                                <p><?= htmlspecialchars($course['category_name']) ?></p>

                            <?php endif; ?>

                            <h3><?= htmlspecialchars($course['title']) ?></h3>

                            <p>
                                <?= htmlspecialchars($course['description'] ?? '') ?>
                            </p>

                            <p>
                                <?= htmlspecialchars($course['course_level'] ?? '') ?>
                                <?= formatDuration((int) $course['duration_weeks']) ?>
                            </p>

                            <?php if (!empty($course['course_link'])): ?>

                                <a href="<?= htmlspecialchars($course['course_link']) ?>">
                                    Learn More
                                </a>

                            <?php endif; ?>

                            <?php if ($isLoggedIn): ?>

                                <div class="card-actions">

                                    <a href="edit.php?id=<?= (int) $course['course_id'] ?>">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?= (int) $course['course_id'] ?>">
                                        Delete
                                    </a>

                                </div>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <?php
                            $linkParams = ['page' => $i];

                            if ($search !== '') {
                                $linkParams['q'] = $search;
                            }

                            if ($categoryId !== false && $categoryId > 0) {
                                $linkParams['category'] = $categoryId;
                            }

                            $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                            ?>

                            <a
                                href="<?= htmlspecialchars($url) ?>"
                                <?= $i === $page ? 'aria-current="page"' : '' ?>
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                    </div>

                <?php endif; ?>

            </section>

            <section id="beginner">

                <h2>Beginner Courses</h2>
                <p>Start learning with these beginner-friendly courses.</p>

                <div class="course-container">

                    <?php if (!$beginnerCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course">

                            <?php if (!empty($course['image'])): ?>

                                <figure>
                                    <img
                                        src="uploads/<?= htmlspecialchars($course['image']) ?>"
                                        alt="<?= htmlspecialchars($course['alt'] ?? $course['title']) ?>"
                                    >

                                    <figcaption>
                                        <?= htmlspecialchars($course['category_name']) ?>
                                    </figcaption>
                                </figure>

                            <?php else: ?>

                                <p><?= htmlspecialchars($course['category_name']) ?></p>

                            <?php endif; ?>

                            <h3><?= htmlspecialchars($course['title']) ?></h3>

                            <p>
                                <?= htmlspecialchars($course['description'] ?? '') ?>
                            </p>

                            <?php if (!empty($course['course_link'])): ?>

                                <a href="<?= htmlspecialchars($course['course_link']) ?>">
                                    Learn More
                                </a>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <section class="resources">

                <h2>Course at a Glance</h2>
                <p>Here is a quick overview of all available courses.</p>

                <ul>

                    <?php foreach ($allCourses as $course): ?>

                        <li>
                            <?= htmlspecialchars($course['title']) ?>
                            (<?= formatDuration((int) $course['duration_weeks']) ?>)
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>

            <section class="resources">

                <h2>Total Study Time</h2>

                <p>
                    Total study time: <?= formatDuration($totalWeeks) ?>
                </p>

            </section>

            <section id="resources" class="resources">

                <h2>Study Resources</h2>
                <p>Useful resources to help you improve your knowledge.</p>

                <ul>

                    <?php foreach ($resources as $resource): ?>

                        <li>

                            <a href="<?= htmlspecialchars($resource['resource_link'] ?? '') ?>">
                                <?= htmlspecialchars($resource['title']) ?>
                            </a>

                            (
                            <?= htmlspecialchars($resource['resource_type'] ?? '') ?>,
                            <?= htmlspecialchars($resource['course_title']) ?>
                            )

                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>

            <section id="media" class="media">

                <h2>Learning Videos</h2>
                <p>Watch this video to learn about HTML.</p>

                <video controls width="100%">
                    <source
                        src="https://www.w3schools.com/html/mov_bbb.mp4"
                        type="video/mp4"
                    >
                    Your browser does not support video.
                </video>

                <h2>Learning Audio</h2>
                <p>Listen to this sample audio.</p>

                <audio controls>
                    <source
                        src="https://www.w3schools.com/html/horse.mp3"
                        type="audio/mpeg"
                    >
                    Your browser does not support audio.
                </audio>

            </section>

        </section>

        <aside>

            <h2>Latest Announcements</h2>

            <ul>

                <?php if (!$announcements): ?>
                    <li>No announcements found.</li>
                <?php endif; ?>

                <?php foreach ($announcements as $announcement): ?>

                    <li>

                        <strong>
                            <?= htmlspecialchars($announcement['title']) ?>
                        </strong>

                        <p>
                            <?= htmlspecialchars($announcement['message'] ?? '') ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($announcement['announcement_date'] ?? '') ?>
                        </p>

                    </li>

                <?php endforeach; ?>

            </ul>

            <h2>Study Tips</h2>

            <ul>
                <li>Make a daily study schedule.</li>
                <li>Take regular breaks.</li>
                <li>Practice what you learn.</li>
                <li>Revise your notes regularly.</li>
            </ul>

        </aside>

    </main>

    <footer id="contact">

        <p>&copy; 2026 Learning Management System. All rights reserved.</p>
        <p>Email: lms@example.com</p>

    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('nav-menu').classList.toggle('active');
        }
    </script>

</body>

</html>
