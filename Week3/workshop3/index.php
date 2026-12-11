<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Algebra Essentials",
        "description" => "Notes and worked examples.",
        "image" => "image/algebra.jpg",
        "alt" => "Algebra equations on a notebook",
        "type" => "Notes",
        "level" => "Beginner",
        "length" => "4 weeks"
    ],
    [
        "title" => "Computer Science Papers",
        "description" => "Past papers with marking schemes.",
        "image" => "image/computer.jpg",
        "alt" => "Laptop showing program code",
        "type" => "Past Papers",
        "level" => "Intermediate",
        "length" => "6 weeks"
    ],
    [
        "title" => "Motion and Forces",
        "description" => "A short video lesson series.",
        "image" => "image/force.jpg",
        "alt" => "Physics equipment on a desk",
        "type" => "Video",
        "level" => "Beginner",
        "length" => "3 weeks"
    ],
    [
        "title" => "Essay Writing Guide",
        "description" => "Plan, write and edit a strong essay.",
        "image" => "image/essay.jpg",
        "alt" => "Person writing an essay",
        "type" => "Study Guide",
        "level" => "Beginner",
        "length" => "2 weeks"
    ],
    [
        "title" => "Cell Biology Quizzes",
        "description" => "Timed practice quizzes with answers.",
        "image" => "image/cell.jpg",
        "alt" => "Microscope in a biology lab",
        "type" => "Quiz",
        "level" => "Intermediate",
        "length" => "5 weeks"
    ],
    [
        "title" => "Report Templates",
        "description" => "Ready-made layouts for reports.",
        "image" => "image/report.jpg",
        "alt" => "Team planning on a whiteboard",
        "type" => "Templates",
        "level" => "Beginner",
        "length" => "1 week"
    ],
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StudyNest | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <a href="#Home" class="brand">StudyNest</a>
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-btn">&#9776;</label>

        <nav>
            <ul>
                <li><a href="#Home">Home</a></li>
                <li><a href="#About">About</a></li>
                <li><a href="#Resources">Resources</a></li>
                <li><a href="#Media">Media</a></li>
                <li><a href="#Contact">Contact</a></li>
            </ul>
        </nav>

        <a href="#" class="login">Log in</a>
    </header>

    <main>
        <section id="Home" class="hero">
            <div class="hero-text">
                <h1>Study smarter with every resource in one place</h1>
                <p>Notes, past papers, video lessons and practice quizzes for every subject.</p>
                <a href="#Resources" class="btn">Get Started</a>
            </div>

            <figure>
                <img src="image/top.webp" alt="Students studying together at a table">
                <figcaption>Students sharing notes in a study group.</figcaption>
            </figure>
        </section>

        <section id="About">
            <h2>Why StudyNest?</h2>

            <div class="features">
                <article>
                    <h3>Notes and guides</h3>
                    <p>Clear notes written by top students and checked by teachers.</p>
                </article>

                <article>
                    <h3>Video lessons</h3>
                    <p>Step-by-step videos that explain the hard topics.</p>
                </article>

                <article>
                    <h3>Practice papers</h3>
                    <p>Past papers and quizzes to test yourself before exams.</p>
                </article>
            </div>
        </section>

        <section id="Resources" class="dark">
            <h2>Explore Our Resources</h2>

            <div class="cards">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="card">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>

                        <div class="meta">
                            <span class="tag"><?= $course["type"] ?></span>
                            <span class="tag"><?= $course["length"] ?></span>
                            <span class="tag free">Free</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <h2 class="sub-heading">Beginner Courses</h2>

            <div class="cards">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>

                        <div class="meta">
                            <span class="tag"><?= $course["type"] ?></span>
                            <span class="tag"><?= $course["length"] ?></span>
                            <span class="tag free">Free</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <h2 class="sub-heading">Course at a glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $line): ?>
                    <li><?= $line ?></li>
                <?php endforeach; ?>
            </ul>

            <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <section id="Media">
            <h2>Learn Anywhere</h2>

            <div class="media-layout">
                <div>
                    <h3>Sample video lesson</h3>
                    <video controls>
                        <source src="videos/JavaScript in 100 Seconds.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>

                    <h3>Study tip of the day</h3>
                    <audio controls>
                        <source src="audio/motivation.mp3" type="audio/mpeg">
                        Your browser does not support the audio tag.
                    </audio>
                </div>

                <aside>
                    <h3>Announcements</h3>
                    <ul>
                        <li>Revision packs are now online.</li>
                        <li>New physics videos added.</li>
                        <li>Study groups open Friday.</li>
                    </ul>

                    <h3>Useful Links</h3>
                    <ul>
                        <li>
                            <a href="https://dribbble.com/shots/23022559-Learning-website-design" target="_blank">
                                Dribbble
                            </a>
                        </li>
                        <li>
                            <a href="https://youtu.be/hKB-YGF14SY?si=-I7E7x4fLeVOiJ-l" target="_blank">
                                YT_Course
                            </a>
                        </li>
                    </ul>
                </aside>
            </div>
        </section>
    </main>

    <footer id="Contact">
        <div class="footer-grid">
            <div>
                <h3>StudyNest</h3>
                <p>A free home for student learning resources.</p>
            </div>

            <div>
                <h3>Explore</h3>
                <ul>
                    <li><a href="#Resources">Resources</a></li>
                    <li><a href="#Media">Media</a></li>
                </ul>
            </div>

            <div>
                <h3>Contact</h3>
                <ul>
                    <li>StudyNest@gmail.com</li>
                    <li>Kathmandu, Nepal</li>
                </ul>
            </div>
        </div>

        <p class="copyright">&copy; 2026 StudyNest. All rights reserved.</p>
    </footer>
</body>

</html>