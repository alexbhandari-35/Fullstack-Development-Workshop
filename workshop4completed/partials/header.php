<?php
require_once __DIR__ . '/../functions.php';
$pageTitle = $pageTitle ?? 'CodeNest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="data:,">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title><?= e($pageTitle) ?></title>
</head>
<body>
	<div class="card">
	<header>
		<nav>
			<h1 id="main-title">CodeNest</h1>
			<ul>
				<li><a href="index.php#dashboard">Dashboard</a></li>
				<li><a href="index.php#courses">Courses</a></li>
				<li><a href="index.php?filter=Beginner#courses">Beginner</a></li>
				<li><a href="index.php#lessons">Lessons</a></li>
				<li><a href="index.php#media">Video &amp; Audio</a></li>
				<li><a href="index.php#library">Resources Library</a></li>
				<li><a class="nav-add" href="add.php">Add Course</a></li>
			</ul>
		</nav>
	</header>

	<main>
