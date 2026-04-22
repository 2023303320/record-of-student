<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="post">
    <h3>Add Student</h3>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="course_year" placeholder="Course & Year" required>
    <input type="text" name="school_attended" placeholder="School Attended" required>
    <input type="submit" value="Add">
</form>
<br>
<?php
$students = [
    [
        'student_id' => 101,
        'full_name' => 'Alice Johnson',
        'course_year' => 'BS Computer Science - 2nd Year',
        'date_enrolled' => '2023-08-15',
        'school_attended' => 'University of Tech',
    ],
    [
        'student_id' => 105,
        'full_name' => 'Emily Davis',
        'course_year' => 'BS Business Administration - 2nd Year',
        'date_enrolled' => '2023-07-25',
        'school_attended' => 'Business University',
    ],
    [
        'student_id' => 103,
        'full_name' => 'Catherine Lee',
        'course_year' => 'BS Engineering - 3rd Year',
        'date_enrolled' => '2022-09-05',
        'school_attended' => 'Engineering Institute',
    ],
    [
        'student_id' => 104,
        'full_name' => 'Daniel Cruz',
        'course_year' => 'BS Architecture - 4th Year',
        'date_enrolled' => '2021-06-20',
        'school_attended' => 'Design School',
    ],
    [
        'student_id' => 102,
        'full_name' => 'Brian Smith',
        'course_year' => 'BS Information Technology - 1st Year',
        'date_enrolled' => '2024-01-10',
        'school_attended' => 'National College',
    ],
];

// Add new student if form submitted
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !empty($_POST['full_name']) &&
    !empty($_POST['course_year']) &&
    !empty($_POST['school_attended'])
) {
    $students[] = [
        'student_id' => rand(200, 999),
        'full_name' => htmlspecialchars($_POST['full_name']),
        'course_year' => htmlspecialchars($_POST['course_year']),
        'date_enrolled' => date('Y-m-d'),
        'school_attended' => htmlspecialchars($_POST['school_attended']),
    ];
}

if (count($students) > 0) {
    echo "<h3>Student Records:</h3><table>";
    echo "<tr><th>ID</th><th>Name</th><th>Course & Year</th><th>Date Enrolled</th><th>School Attended</th></tr>";
    foreach ($students as $row) {
        echo "<tr>
                <td>{$row['student_id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['course_year']}</td>
                <td>{$row['date_enrolled']}</td>
                <td>{$row['school_attended']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}
?>
</body>
</html>
