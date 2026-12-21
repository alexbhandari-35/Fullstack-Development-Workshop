<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$filter = isset($_GET['filter']) && is_string($_GET['filter']) ? trim($_GET['filter']) : '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$levels = courseLevels();

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '' && !in_array($filter, $levels, true)) {
    $filter = '';
}

if ($filter !== '') {
    $where[] = 'm.CourseLevel = :filter';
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

$sql = 'SELECT m.CourseID, m.CourseName, m.Description, m.CourseImage, m.CourseLevel'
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

// Totals for the "Course at a glance" section.
$summary = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(CourseLevel = 'Beginner'), 0) AS beginner,
        COALESCE(SUM(CourseLevel = 'Intermediate'), 0) AS intermediate,
        COALESCE(SUM(CourseLevel = 'Advanced'), 0) AS advanced,
        COALESCE(SUM(CourseImage IS NOT NULL AND CourseImage <> ''), 0) AS with_image
     FROM Course"
)->fetch();

$pageTitle = 'CodeNest | Courses';
require __DIR__ . '/partials/header.php';
?>
		<section id="dashboard">
			<article>
				<h2>Web Development Learning Hub</h2>
				<p>Welcome to CodeNest. Learn HTML, CSS, JavaScript and SQL with simple lessons, videos and study guides made for students.</p>
				<p><a class="button-link" href="#courses">Start learning</a></p>
			</article>
		</section>

		<section id="courses">
			<h2>Courses</h2>
			<p class="section-note">Search, filter and manage every course in the catalogue.</p>

			<form class="search-form" method="get" action="index.php">
				<div class="field">
					<label for="q">Search by title</label>
					<input type="search" id="q" name="q" placeholder="Search courses"
					       value="<?= e($search) ?>">
				</div>
				<div class="field">
					<label for="filter">Level</label>
					<select name="filter" id="filter">
						<option value="">All levels</option>
						<?php foreach ($levels as $level): ?>
							<option value="<?= e($level) ?>"<?= $filter === $level ? ' selected' : '' ?>><?= e($level) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="search-actions">
					<button type="submit">Search</button>
					<a class="button-link secondary" href="index.php">Reset</a>
				</div>
			</form>

			<p class="result-summary" aria-live="polite">
				<?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?> found
				<?php if ($totalRecords > 0): ?>
					&middot; showing <?= $offset + 1 ?>&ndash;<?= $offset + count($rows) ?> (page <?= $page ?> of <?= $totalPages ?>)
				<?php endif; ?>
			</p>

			<div class="course-grid">
				<?php if (!$rows): ?>
					<p class="empty-state">No records found.</p>
				<?php endif; ?>

				<?php foreach ($rows as $row): ?>
					<article class="course-card">
						<?php if (!empty($row['CourseImage'])): ?>
							<img class="course-image"
							     src="uploads/<?= rawurlencode($row['CourseImage']) ?>"
							     alt="<?= e($row['CourseName']) ?> course cover">
						<?php else: ?>
							<div class="course-placeholder" aria-hidden="true"><?= e(firstLetter($row['CourseName'])) ?></div>
						<?php endif; ?>

						<div class="course-body">
							<h3><?= e($row['CourseName']) ?></h3>
							<p><?= e($row['Description'] ?? '') ?></p>
							<p class="course-meta">
								<span class="badge badge-<?= e(levelClass($row['CourseLevel'])) ?>"><?= e($row['CourseLevel']) ?></span>
							</p>
							<div class="course-actions">
								<a class="button-link small" href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
								<a class="button-link small danger" href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ($totalRecords > 0): ?>
				<nav class="pagination" aria-label="Course pages">
					<?php
					$pageParams = [];
					if ($search !== '') {
						$pageParams['q'] = $search;
					}
					if ($filter !== '') {
						$pageParams['filter'] = $filter;
					}

					for ($i = 1; $i <= $totalPages; $i++) {
						$linkParams = ['page' => $i] + $pageParams;
						$url = 'index.php?' . http_build_query($linkParams) . '#courses';
						?>
						<a class="<?= $i === $page ? 'is-current' : '' ?>"
						   href="<?= e($url) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
					<?php } ?>
				</nav>
			<?php endif; ?>
		</section>

		<section id="glance">
			<h2>Course at a glance</h2>
			<ul class="glance-list">
				<li>Beginner: <?= (int) $summary['beginner'] ?></li>
				<li>Intermediate: <?= (int) $summary['intermediate'] ?></li>
				<li>Advanced: <?= (int) $summary['advanced'] ?></li>
				<li>With an uploaded image: <?= (int) $summary['with_image'] ?></li>
			</ul>
			<p class="study-total">Total courses: <?= (int) $summary['total'] ?></p>
		</section>

		<section id="lessons">
			<h2>Upcoming Lessons</h2>
			<ol>
				<li>HTML Basics - Wednesday, 25 November</li>
				<li>CSS Layouts - Monday, 30 November</li>
				<li>SQL and Databases - Friday, 4 December</li>
			</ol>
		</section>

		<section id="media">
			<h2>Video &amp; Audio</h2>
			<div class="media-box">
				<article>
					<h3>How the web works</h3>
					<video controls width="400">
						<source src="media/how-the-web-works.mp4" type="video/mp4">
						Your browser does not support the video tag.
					</video>
				</article>
				<article>
					<h3>Study tip of the day</h3>
					<audio controls>
						<source src="media/study-tip.mp3" type="audio/mpeg">
						Your browser does not support the audio tag.
					</audio>
				</article>
			</div>
		</section>

		<section id="library">
			<h2>Resources Library</h2>
			<figure>
				<img src="images/boxmodel.svg" alt="Diagram of the CSS box model" width="400">
				<figcaption>The CSS box model: content, padding and margin.</figcaption>
			</figure>
			<ul>
				<li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a></li>
				<li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">Flexbox guide</a></li>
				<li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">Grid guide</a></li>
			</ul>
		</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
