<?php
require_once 'functions.php';
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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

            <!-- All Available Courses -->
            <section id="courses">
                <h2>Our Available Courses</h2>

                <p>Choose a course and start learning something new.</p>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course">

                            <figure>
                                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

                                <figcaption>
                                    <?= $course["category"]["Type"] ?>
                                </figcaption>
                            </figure>

                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                            <a href="<?= $course["link"] ?>">Learn More</a>

                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- Beginner Courses -->
            <section id="beginner">
                <h2>Beginner Courses</h2>

                <p>Start learning with these beginner-friendly courses.</p>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course">

                            <figure>
                                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

                                <figcaption>
                                    <?= $course["category"]["Type"] ?>
                                </figcaption>
                            </figure>

                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                            <a href="<?= $course["link"] ?>">Learn More</a>

                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- Course at a Glance -->
            <section class="resources">
                <h2>Course at a Glance</h2>

                <p>Here is a quick overview of all available courses.</p>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <!-- Total Study Time -->
            <section class="resources">
                <h2>Total Study Time</h2>

                <p>
                    Total study time: <?= formatDuration($totalWeeks) ?>
                </p>
            </section>

            <!-- Study Resources -->
            <section id="resources" class="resources">
                <h2>Study Resources</h2>

                <p>Useful resources to help you improve your knowledge.</p>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/">Programming Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/">Online Courses</a>
                    </li>

                    <li>
                        <a href="https://www.wikipedia.org/">General Knowledge</a>
                    </li>
                </ul>
            </section>

            <!-- Learning Media -->
            <section id="media" class="media">
                <h2>Learning Videos</h2>

                <p>Watch this video to learn about HTML.</p>

                <video controls width="100%">
                    <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>

                <h2>Learning Audio</h2>

                <p>Listen to this sample audio.</p>

                <audio controls>
                    <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </section>

        </section>

        <aside>
            <h2>Latest Announcements</h2>

            <ul>
                <li>New programming course is available.</li>
                <li>Full Stack Development study materials updated.</li>
                <li>New learning videos uploaded.</li>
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
            document.getElementById("nav-menu").classList.toggle("active");
        }
    </script>

</body>

</html>
