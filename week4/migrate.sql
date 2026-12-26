-- Run ONCE in phpMyAdmin (SQL tab). Keeps your existing Course table and rows.
-- Your table has: CourseID, CourseName, Description, InstructorID.

ALTER TABLE Course
    MODIFY CourseName VARCHAR(150) NOT NULL,
    MODIFY Description TEXT NOT NULL,
    ADD COLUMN CourseImage VARCHAR(255) NULL,
    ADD COLUMN CourseAlt VARCHAR(150) NULL,
    ADD COLUMN CourseLink VARCHAR(255) NULL,
    ADD COLUMN CategoryName VARCHAR(100) NOT NULL DEFAULT 'General',
    ADD COLUMN CourseLevel VARCHAR(20) NOT NULL DEFAULT 'Beginner',
    ADD COLUMN CourseLength INT NOT NULL DEFAULT 4;

-- OPTIONAL: nicer values for your 4 existing rows (edit as you like)
UPDATE Course SET CategoryName = 'Computer Science', CourseLevel = 'Beginner',
    CourseLength = 6, CourseLink = 'https://www.w3schools.com/' WHERE CourseID = 1;
UPDATE Course SET CategoryName = 'Computer Science', CourseLevel = 'Intermediate',
    CourseLength = 8, CourseLink = 'https://www.w3schools.com/php/' WHERE CourseID = 2;
UPDATE Course SET CategoryName = 'Computer Science', CourseLevel = 'Beginner',
    CourseLength = 5, CourseLink = 'https://www.w3schools.com/js/' WHERE CourseID = 3;
UPDATE Course SET CategoryName = 'Computer Science', CourseLevel = 'Intermediate',
    CourseLength = 6, CourseLink = 'https://www.w3schools.com/mysql/' WHERE CourseID = 4;
