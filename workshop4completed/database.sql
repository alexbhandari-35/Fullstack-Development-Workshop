-- CodeNest - Week 4 workshop database setup
-- Main table: Course (CourseID, CourseName, Description, CourseImage, CourseLevel)
--
-- Import this file once in phpMyAdmin (database: np03cs4a250233) BEFORE opening the site.
-- The file is safe to run again: a column is added only when it is missing.
--
-- CourseImage is the required image column from Workshop Part 1.
-- CourseLevel is added so the original Week 2 level badges and the Workshop Part 2
-- level filter use a real column in the Course table.

ALTER TABLE Course
    ADD COLUMN IF NOT EXISTS CourseImage VARCHAR(255) NULL AFTER Description,
    ADD COLUMN IF NOT EXISTS CourseLevel VARCHAR(20) NOT NULL DEFAULT 'Beginner' AFTER CourseImage;

-- Keep the levels that the original Week 2 CodeNest page used for these four courses.
UPDATE Course SET CourseLevel = 'Beginner'
WHERE CourseName IN ('HTML Basics', 'CSS Layouts');

UPDATE Course SET CourseLevel = 'Intermediate'
WHERE CourseName IN ('JavaScript Intro', 'Databases (SQL)');
