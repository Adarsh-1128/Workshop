<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CategoryID, Title, Description, Level, LengthWeeks, Image
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = ['Beginner', 'Intermediate', 'Advanced'];
$title = $record['Title'];
$description = $record['Description'] ?? '';
$level = $record['Level'];
$weeks = (string) $record['LengthWeeks'];
$categoryId = (string) $record['CategoryID'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = trim($_POST['weeks'] ?? '');
    $categoryId = trim($_POST['category_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Title is required and must fit the title column.';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description is too long.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    $weeksInt = filter_var($weeks, FILTER_VALIDATE_INT);
    if ($weeksInt === false || $weeksInt < 1) {
        $errors[] = 'Length must be a whole number of weeks.';
    }

    $catInt = filter_var($categoryId, FILTER_VALIDATE_INT);
    if ($catInt === false) {
        $errors[] = 'Category ID must be a whole number.';
    } else {
        $check = $pdo->prepare('SELECT CategoryID FROM Category WHERE CategoryID = :id');
        $check->execute(['id' => $catInt]);
        if (!$check->fetch()) {
            $errors[] = 'That category does not exist.';
        }
    }

        $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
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

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }
        if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CategoryID = :cat, Title = :title, Description = :description,
                     Image = COALESCE(:image, Image),
                     Level = :level, LengthWeeks = :weeks
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'cat' => $catInt,
                'title' => $title,
                'description' => $description,
                'image' => $imageFile, // NULL keeps the current image
                'level' => $level,
                'weeks' => $weeksInt,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course | StudyNest</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <a href="index.php" class="brand">StudyNest</a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="add.php">Add Course</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="form-page">
            <h2>Edit Course</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <label for="title">Title</label>
                <input type="text" id="title" name="title"
                    value="<?= htmlspecialchars($title) ?>">

                <label for="description">Description</label>
                <input type="text" id="description" name="description"
                    value="<?= htmlspecialchars($description) ?>">

                <label for="level">Level</label>
                <select id="level" name="level">
                    <?php foreach ($levels as $l): ?>
                        <option value="<?= htmlspecialchars($l) ?>"
                            <?= $level === $l ? 'selected' : '' ?>>
                            <?= htmlspecialchars($l) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="weeks">Length (weeks)</label>
                <input type="text" id="weeks" name="weeks"
                    value="<?= htmlspecialchars($weeks) ?>">

                <label for="category_id">Category ID</label>
                <input type="text" id="category_id" name="category_id"
                    value="<?= htmlspecialchars($categoryId) ?>">
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
                <button type="submit">Save changes</button>
            </form>
        </section>
    </main>
</body>

</html>