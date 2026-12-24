<?php
require 'session_config.php';
require_once 'functions.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.Image, m.AltText, m.Level, m.LengthWeeks'
    . $fromSql . $whereSql
    . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="add.php">Add Course</a></li>
                <?php else: ?>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="login">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login">Log in</a>
        <?php endif; ?>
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
    <form method="get" action="index.php#Resources" class="search">
    <input type="search" name="q" placeholder="Search"
           value="<?= htmlspecialchars($search) ?>">

    <select name="filter">
        <option value="">All</option>
        <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
        <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
        <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
    </select>

    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>
    <div class="cards">
        <?php if (!$rows): ?>
            <p>No records found.</p>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
            <article class="card">
                <?php if (!empty($row['Image'])): ?>
                    <?php $src = str_contains($row['Image'], '/')
                        ? $row['Image']
                        : 'uploads/' . rawurlencode($row['Image']); ?>
                    <img src="<?= htmlspecialchars($src) ?>"
                         alt="<?= htmlspecialchars($row['AltText'] ?? '') ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($row['Title']) ?></h3>
                <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

                <div class="meta">
                    <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                    <span class="tag"><?= htmlspecialchars($row['Level']) ?></span>
                    <span class="tag"><?= htmlspecialchars(formatDuration((int) $row['LengthWeeks'])) ?></span>
                    <span class="tag free">Free</span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php
            $linkParams = ['page' => $i];
            if ($search !== '') {
                $linkParams['q'] = $search;
            }
            if ($filter !== '') {
                $linkParams['filter'] = $filter;
            }
            $url = 'index.php?' . http_build_query($linkParams) . '#Resources';
            ?>
            <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' class="active"' : '' ?>><?= $i ?></a>
        <?php endfor; ?>
    </div>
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