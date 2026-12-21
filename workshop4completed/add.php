<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = '';
$description = '';
$level = 'Beginner';
$levels = courseLevels();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = postValue('title');
    $description = postValue('description');
    $level = postValue('level');

    if ($title === '' || textLength($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if ($description === '' || textLength($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }

    if (!in_array($level, $levels, true)) {
        $errors[] = 'Choose a valid course level: Beginner, Intermediate or Advanced.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;
    $fileError = is_array($file)
        ? ($file['error'] ?? UPLOAD_ERR_NO_FILE)
        : UPLOAD_ERR_NO_FILE;

    if ($file !== null && (
        !is_array($file)
        || is_array($fileError)
        || !isset($file['tmp_name'], $file['size'])
    )) {
        $errors[] = 'The upload failed. Please try again.';
    } elseif ($fileError !== UPLOAD_ERR_NO_FILE) {
        if ($fileError === UPLOAD_ERR_INI_SIZE || $fileError === UPLOAD_ERR_FORM_SIZE) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } elseif ($fileError !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $mime = detectImageMime($file['tmp_name']);
            if ($mime === null || !isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!is_dir(__DIR__ . '/uploads') || !move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseName, Description, CourseImage, CourseLevel)
                 VALUES (:title, :description, :image, :level)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile, // NULL when no file was chosen
                'level' => $level,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                @unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course | CodeNest';
require __DIR__ . '/partials/header.php';
?>
		<section id="course-form">
			<h2>Add Course</h2>
			<p class="section-note">Create a new course record. Fields marked with a label are required unless they say optional.</p>

			<?php if ($errors): ?>
				<ul class="errors" role="alert">
					<?php foreach ($errors as $error): ?>
						<li><?= e($error) ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<form class="record-form" method="post" action="add.php" enctype="multipart/form-data">
				<div class="form-field">
					<label for="title">Course title</label>
					<input type="text" id="title" name="title" maxlength="100" required
					       value="<?= e($title) ?>">
					<p class="form-hint">Required, maximum 100 characters.</p>
				</div>

				<div class="form-field">
					<label for="description">Description</label>
					<textarea id="description" name="description" maxlength="255" required><?= e($description) ?></textarea>
					<p class="form-hint">Required, maximum 255 characters.</p>
				</div>

				<div class="form-field">
					<label for="level">Level</label>
					<select id="level" name="level" required>
						<?php foreach ($levels as $option): ?>
							<option value="<?= e($option) ?>"<?= $level === $option ? ' selected' : '' ?>><?= e($option) ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-field">
					<label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
					<input type="file" id="file" name="file"
					       accept="image/jpeg,image/png,image/webp">
					<p class="form-hint">Optional. Uploads are checked by content and saved with a random filename.</p>
				</div>

				<div class="form-actions">
					<button type="submit">Add Course</button>
					<a class="button-link secondary" href="index.php">Cancel</a>
				</div>
			</form>
		</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
