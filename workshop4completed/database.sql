ALTER TABLE Course
    ADD COLUMN IF NOT EXISTS CourseImage VARCHAR(255) NULL AFTER Description,
    ADD COLUMN IF NOT EXISTS CourseLevel VARCHAR(20) NOT NULL DEFAULT 'Beginner' AFTER CourseImage;

-- Keep the levels that the original Week 2 CodeNest page used for these four courses.
UPDATE Course SET CourseLevel = 'Beginner'
WHERE CourseName IN ('HTML Basics', 'CSS Layouts');

UPDATE Course SET CourseLevel = 'Intermediate'
WHERE CourseName IN ('JavaScript Intro', 'Databases (SQL)');
