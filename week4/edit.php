<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$instructors = getInstructors($pdo);
$currentImage = $record['CourseImage'];
$errors = [];
$data = [
    'title'       => $record['CourseName'],
    'description' => $record['Description'] ?? '',
    'instructor'  => (string) ($record['InstructorID'] ?? ''),
    'category'    => $record['CategoryName'],
    'level'       => $record['CourseLevel'],
    'length'      => (string) $record['CourseLength'],
    'alt'         => $record['CourseAlt'] ?? '',
    'link'        => $record['CourseLink'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validateCourse($_POST, $instructors);

    $file = $_FILES['file'] ?? null;
    $mime = checkUpload($file, $errors);

    $imageFile = null;
    $imagePath = null;
    if (!$errors && $mime !== null) {
        [$imageFile, $imagePath] = saveUpload($file, $mime, $errors);
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course SET
                    CourseName = :title,
                    Description = :description,
                    InstructorID = :instructor,
                    CourseImage = COALESCE(:image, CourseImage),
                    CourseAlt = :alt,
                    CourseLink = :link,
                    CategoryName = :category,
                    CourseLevel = :level,
                    CourseLength = :length
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $data['title'],
                'description' => $data['description'],
                'instructor'  => (int) $data['instructor'],
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $data['alt'] === '' ? null : $data['alt'],
                'link'        => $data['link'] === '' ? null : $data['link'],
                'category'    => $data['category'],
                'level'       => $data['level'],
                'length'      => (int) $data['length'],
                'id'          => $id,
            ]);

            // New image saved: remove the old file
            if ($imageFile !== null) {
                deleteLocalImage($record['CourseImage']);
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

$pageTitle = 'Edit Course - LearnSpace';
$button = 'Save changes';
require __DIR__ . '/header.php';
?>

<main class="form-page">
    <h2>Edit Course</h2>
    <?php require __DIR__ . '/form.php'; ?>
</main>

<?php require __DIR__ . '/footer.php'; ?>
