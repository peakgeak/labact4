<!DOCTYPE html>
<html>
<head>
    <title>Course Information</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: auto;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #2196F3;
            color: white;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<?php

class Course {
    public $course_code;
    public $course_name;
    public $course_instructor;

    // Constructor
    function __construct($course_code, $course_name, $course_instructor) {
        $this->course_code = $course_code;
        $this->course_name = $course_name;
        $this->course_instructor = $course_instructor;
    }
}

// Create Course Objects
$course1 = new Course("IT101", "Introduction to IT", "Prof. Garcia");
$course2 = new Course("CS102", "Programming Fundamentals", "Prof. Mendoza");

?>

<h2>Course Information</h2>

<table>
    <tr>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Course Instructor</th>
    </tr>

    <tr>
        <td><?php echo $course1->course_code; ?></td>
        <td><?php echo $course1->course_name; ?></td>
        <td><?php echo $course1->course_instructor; ?></td>
    </tr>

    <tr>
        <td><?php echo $course2->course_code; ?></td>
        <td><?php echo $course2->course_name; ?></td>
        <td><?php echo $course2->course_instructor; ?></td>
    </tr>
</table>

</body>
</html>