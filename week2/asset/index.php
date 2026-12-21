<?php
	require_once 'functions.php';

	$featuredCourses = [
		[
			"title" => "HTML Basics",
			"description" => "Learn tags, links, images and page structure.",
			"image" => "images/html.svg",
			"alt" => "HTML Basics course cover",
			"category" => ["Level" => "Beginner", "Length" => "4 weeks"]
		],
		[
			"title" => "CSS Layouts",
			"description" => "Style pages with Flexbox, Grid and media queries.",
			"image" => "images/css.svg",
			"alt" => "CSS Layouts course cover",
			"category" => ["Level" => "Beginner", "Length" => "5 weeks"]
		],
		[
			"title" => "JavaScript Intro",
			"description" => "Add behaviour to your pages with simple scripts.",
			"image" => "images/js.svg",
			"alt" => "JavaScript Intro course cover",
			"category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
		],
		[
			"title" => "Databases (SQL)",
			"description" => "Store and query data with SELECT and JOIN.",
			"image" => "images/sql.svg",
			"alt" => "Databases SQL course cover",
			"category" => ["Level" => "Intermediate", "Length" => "4 weeks"]
		]
	];

	$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
	$courseSummaries = getCourseSummaries($featuredCourses);
	$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>CodeNest</title>
</head>
<body>
	<div class="card">
	<header>
		<nav>
			<h1 id="main-title">CodeNest</h1>
			<ul>
				<li><a href="#dashboard">Dashboard</a></li>
				<li><a href="#courses">Courses</a></li>
				<li><a href="#beginner">Beginner</a></li>
				<li><a href="#lessons">Lessons</a></li>
				<li><a href="#media">Video &amp; Audio</a></li>
				<li><a href="#library">Resources Library</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="dashboard">
			<article>
				<h2>Web Development Learning Hub</h2>
				<p>Welcome to CodeNest. Learn HTML, CSS, JavaScript and SQL with simple lessons, videos and study guides made for students.</p>
				<p><a href="#courses">Start learning</a></p>
			</article>
		</section>

		<section id="courses">
			<h2>Courses</h2>
			<div class="course-grid">
				<?php foreach ($featuredCourses as $course): ?>
				<article>
					<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
					<h3><?= $course["title"] ?></h3>
					<p><?= $course["description"] ?></p>
					<p class="course-meta"><span class="badge"><?= $course["category"]["Level"] ?></span><?= $course["category"]["Length"] ?></p>
				</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section id="beginner">
			<h2>Beginner Courses</h2>
			<div class="course-grid">
				<?php foreach ($beginnerCourses as $course): ?>
				<article>
					<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
					<h3><?= $course["title"] ?></h3>
					<p><?= $course["description"] ?></p>
					<p class="course-meta"><span class="badge"><?= $course["category"]["Level"] ?></span><?= $course["category"]["Length"] ?></p>
				</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section id="glance">
			<h2>Course at a glance</h2>
			<ul>
				<?php foreach ($courseSummaries as $summary): ?>
				<li><?= $summary ?></li>
				<?php endforeach; ?>
			</ul>
			<p class="study-total">Total study time: <?= formatDuration($totalWeeks) ?></p>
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
				<li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
				<li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank">Flexbox guide</a></li>
				<li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank">Grid guide</a></li>
			</ul>
		</section>
	</main>

	<aside>
		<h2>Announcements</h2>
		<ul>
			<li>New CSS Grid lesson added</li>
			<li>HTML quiz on Wednesday</li>
		</ul>
		<h2>Study Tips</h2>
		<ul>
			<li>Study in 25 minute blocks</li>
			<li>Practise by building small pages</li>
		</ul>
		<h2>Quick Links</h2>
		<ul>
			<li><a href="#courses">Courses</a></li>
			<li><a href="#library">Library</a></li>
		</ul>
	</aside>
</div>

	<footer>
		<p>&copy; 2026 CodeNest | 5CS045 Full Stack Web Development, Herald College</p>
	</footer>
</body>
</html>