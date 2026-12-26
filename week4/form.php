<?php
/* Shared form for add.php and edit.php.
   Needs: $errors (array), $data (array), $instructors (array), $button (string)
   Optional: $currentImage (stored image of the record being edited) */
?>
<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?php echo htmlspecialchars($error); ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="150"
           value="<?php echo htmlspecialchars($data['title']); ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($data['description']); ?></textarea>

    <label for="instructor">Instructor</label>
    <select id="instructor" name="instructor">
        <option value="">-- Choose an instructor --</option>
        <?php foreach ($instructors as $instId => $instLabel): ?>
            <option value="<?php echo (int) $instId; ?>"
                <?php echo (string) $data['instructor'] === (string) $instId ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($instLabel); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="category">Category</label>
    <input type="text" id="category" name="category" maxlength="100"
           value="<?php echo htmlspecialchars($data['category']); ?>">

    <label for="level">Level</label>
    <select id="level" name="level">
        <option value="">-- Choose a level --</option>
        <?php foreach (COURSE_LEVELS as $lvl): ?>
            <option value="<?php echo htmlspecialchars($lvl); ?>"
                <?php echo $data['level'] === $lvl ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($lvl); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="length">Length (weeks)</label>
    <input type="number" id="length" name="length" min="1" max="52"
           value="<?php echo htmlspecialchars($data['length']); ?>">

    <label for="link">Learn more link (optional)</label>
    <input type="text" id="link" name="link" maxlength="255" placeholder="https://..."
           value="<?php echo htmlspecialchars($data['link']); ?>">

    <?php if (!empty($currentImage)): ?>
        <p>Current image:</p>
        <img class="current-image" src="<?php echo htmlspecialchars(courseImageSrc($currentImage)); ?>" alt="">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">
    <?php if (!empty($currentImage)): ?>
        <small>Leave empty to keep the current image.</small>
    <?php endif; ?>

    <label for="alt">Image description (optional)</label>
    <input type="text" id="alt" name="alt" maxlength="150"
           value="<?php echo htmlspecialchars($data['alt']); ?>">

    <button type="submit"><?php echo htmlspecialchars($button); ?></button>
    <a href="index.php">Cancel</a>

</form>
