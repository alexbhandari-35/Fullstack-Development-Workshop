<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, CourseImage, CourseLevel
     FROM Course
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    $pageTitle = 'Course not found | CodeNest';
    require __DIR__ . '/partials/header.php';
    ?>
		<section id="not-found">
			<h2>Course not found</h2>
			<p>The course you tried to delete does not exist or has already been deleted.</p>
			<p><a class="button-link" href="index.php">Back to courses</a></p>
		</section>
    <?php
    require __DIR__ . '/partials/footer.php';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be used by a lesson or resource.';
    }
}

$pageTitle = 'Delete Course | CodeNest';
require __DIR__ . '/partials/header.php';
?>
		<section id="delete-course">
			<h2>Delete Course</h2>

			<?php if ($error): ?>
				<p class="error" role="alert"><?= e($error) ?></p>
			<?php endif; ?>

			<div class="confirm-box">
				<?php if (!empty($record['CourseImage'])): ?>
					<img class="confirm-image"
					     src="uploads/<?= rawurlencode($record['CourseImage']) ?>"
					     alt="Image for <?= e($record['CourseName']) ?>">
				<?php endif; ?>

				<p>
					Are you sure you want to delete
					<strong><?= e($record['CourseName']) ?></strong>?
				</p>
				<p class="form-hint">The course record and its uploaded image will be removed. This cannot be undone.</p>

				<form method="post" action="delete.php?id=<?= (int) $id ?>">
					<button class="danger" type="submit">Yes, delete</button>
					<a class="button-link secondary" href="index.php">Cancel</a>
				</form>
			</div>
		</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
