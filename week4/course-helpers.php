<?php
// Shared by index.php, add.php, edit.php and delete.php.

const COURSE_LEVELS = ['Beginner', 'Intermediate', 'Advanced'];
const COURSE_COLUMNS = 'CourseID, CourseName, Description, InstructorID, CourseImage,
                        CourseAlt, CourseLink, CategoryName, CourseLevel, CourseLength';

const UPLOAD_MAX_SIZE = 2 * 1024 * 1024; // 2 MB
const UPLOAD_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

function isHttpUrl(string $value): bool
{
    return filter_var($value, FILTER_VALIDATE_URL) !== false
        && preg_match('#^https?://#i', $value) === 1;
}

// [InstructorID => label] for the dropdown. Uses the first column with "name"
// in its title, otherwise the first text column.
function getInstructors(PDO $pdo): array
{
    $rows = $pdo->query('SELECT * FROM Instructor ORDER BY InstructorID')->fetchAll();
    $list = [];
    foreach ($rows as $row) {
        $label = null;
        foreach ($row as $col => $val) {
            if ($col !== 'InstructorID' && stripos($col, 'name') !== false && $val !== null && $val !== '') {
                $label = (string) $val;
                break;
            }
        }
        if ($label === null) {
            foreach ($row as $col => $val) {
                if ($col !== 'InstructorID' && is_string($val) && $val !== '') {
                    $label = $val;
                    break;
                }
            }
        }
        $list[(int) $row['InstructorID']] = $label ?? ('Instructor ' . $row['InstructorID']);
    }
    return $list;
}

// Returns [cleanedData, errors] for the text fields
function validateCourse(array $post, array $instructors): array
{
    $errors = [];
    $data = [
        'title'       => trim($post['title'] ?? ''),
        'description' => trim($post['description'] ?? ''),
        'instructor'  => trim($post['instructor'] ?? ''),
        'category'    => trim($post['category'] ?? ''),
        'level'       => trim($post['level'] ?? ''),
        'length'      => trim($post['length'] ?? ''),
        'alt'         => trim($post['alt'] ?? ''),
        'link'        => trim($post['link'] ?? ''),
    ];

    if ($data['title'] === '' || mb_strlen($data['title']) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if ($data['description'] === '' || mb_strlen($data['description']) > 2000) {
        $errors[] = 'Description is required and must be 2000 characters or fewer.';
    }

    // Related record: the instructor must really exist
    $instructorId = filter_var($data['instructor'], FILTER_VALIDATE_INT);
    if ($instructorId === false || !array_key_exists($instructorId, $instructors)) {
        $errors[] = 'Please choose a valid instructor.';
    }

    if ($data['category'] === '' || mb_strlen($data['category']) > 100) {
        $errors[] = 'Category is required and must be 100 characters or fewer.';
    }
    if (!in_array($data['level'], COURSE_LEVELS, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    $length = filter_var($data['length'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($length === false) {
        $errors[] = 'Length must be a whole number of weeks between 1 and 52.';
    }

    if ($data['link'] !== '' && (mb_strlen($data['link']) > 255 || !isHttpUrl($data['link']))) {
        $errors[] = 'Link must be a valid http(s) URL (255 characters or fewer), or left empty.';
    }
    if (mb_strlen($data['alt']) > 150) {
        $errors[] = 'Image description must be 150 characters or fewer.';
    }

    return [$data, $errors];
}

/* ---------- Image upload ---------- */

// Checks the uploaded file. Returns its real MIME type, or null when there is
// no file or the file is not valid (an error message is added to $errors).
function checkUpload(?array $file, array &$errors): ?string
{
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    // Look at the real file content, not the name or the browser's claim
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset(UPLOAD_TYPES[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    return $mime;
}

// Moves the file into uploads/ under a random name.
// Returns [filename, fullPath], or [null, null] with an error added.
function saveUpload(array $file, string $mime, array &$errors): array
{
    $imageFile = bin2hex(random_bytes(16)) . '.' . UPLOAD_TYPES[$mime];
    $imagePath = __DIR__ . '/uploads/' . $imageFile;
    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
        $errors[] = 'The image could not be saved.';
        return [null, null];
    }
    return [$imageFile, $imagePath];
}

// Deletes a stored upload. Full URLs are left alone.
function deleteLocalImage(?string $image): void
{
    if ($image === null || $image === '' || preg_match('#^https?://#i', $image)) {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($image);
    if (is_file($path)) {
        unlink($path);
    }
}

// Full URLs are used as-is. A plain filename is looked up in uploads/.
function courseImageSrc(?string $image): string
{
    if ($image === null || $image === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }
    return 'uploads/' . rawurlencode($image);
}

// Database row -> the same array shape as Week 2 (so function.php works unchanged)
function mapCourseRow(array $row): array
{
    return [
        "id" => (int) $row["CourseID"],
        "title" => $row["CourseName"],
        "description" => $row["Description"] ?? '',
        "image" => courseImageSrc($row["CourseImage"]),
        "alt" => $row["CourseAlt"] ?: $row["CourseName"],
        "link" => $row["CourseLink"] ?? '',
        "category" => [
            "Name" => $row["CategoryName"],
            "Level" => $row["CourseLevel"],
            "Length" => (int) $row["CourseLength"]
        ]
    ];
}
