<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';

$instructors = getInstructors($pdo);

$errors = [];
$data = [
    'title' => '', 'description' => '', 'instructor' => '', 'category' => '',
    'level' => '', 'length' => '', 'alt' => '', 'link' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validateCourse($_POST, $instructors);

    // Validate the file, then move it only if everything else is valid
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
                'INSERT INTO Course
                    (CourseName, Description, InstructorID, CourseImage, CourseAlt,
                     CourseLink, CategoryName, CourseLevel, CourseLength)
                 VALUES
                    (:title, :description, :instructor, :image, :alt,
                     :link, :category, :level, :length)'
            );
            $stmt->execute([
                'title'       => $data['title'],
                'description' => $data['description'],
                'instructor'  => (int) $data['instructor'],
                'image'       => $imageFile, // NULL when no file was chosen
                'alt'         => $data['alt'] === '' ? null : $data['alt'],
                'link'        => $data['link'] === '' ? null : $data['link'],
                'category'    => $data['category'],
                'level'       => $data['level'],
                'length'      => (int) $data['length'],
            ]);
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

$pageTitle = 'Add Course - LearnSpace';
$button = 'Add Course';
require __DIR__ . '/header.php';
?>

<main class="form-page">
    <h2>Add Course</h2>
    <?php require __DIR__ . '/form.php'; ?>
</main>

<?php require __DIR__ . '/footer.php'; ?>
