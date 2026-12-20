CREATE TABLE IF NOT EXISTS Students (
Student_ID INTEGER PRIMARY KEY,
Name TEXT,
Age INTEGER,
Marks REAL
);

CREATE TABLE IF NOT EXISTS Students (
Student_ID INTEGER PRIMARY KEY,
Name TEXT,
Age INTEGER,
Marks REAL
);

INSERT INTO Students
(Student_ID, Name, Age, Marks)
VALUES
(1, 'Ali', 22, 85);

INSERT INTO Students
(Student_ID, Name, Age, Marks)
VALUES
(2, 'Sara', 23, 92),
(3, 'Ahmed', 21, 75),
(4, 'Usman', 24, 65),
(5, 'Ayesha', 22, 95),
(6, 'Hassan', 23, 78),
(7, 'Fatima', 21, 88);

SELECT * FROM Students;

SELECT Name, Marks FROM Students;

SELECT * FROM Students
WHERE Marks > 75;

SELECT * FROM Students
ORDER BY Marks DESC;

SELECT * FROM Students
ORDER BY Marks DESC
LIMIT 3;

