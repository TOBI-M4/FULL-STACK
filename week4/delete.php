<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/course-helpers.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseName, CourseImage FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // Remove the image file after the DELETE
        deleteLocalImage($record['CourseImage']);

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Course - LearnSpace';
require __DIR__ . '/header.php';
?>

<main class="form-page">
    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
       <strong><?php echo htmlspecialchars($record['CourseName']); ?></strong>?</p>

    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>

<?php require __DIR__ . '/footer.php'; ?>
