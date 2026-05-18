<!DOCTYPE html>
<html>
<head>
    <title>Student Information</title>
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
            background-color: #4CAF50;
            color: white;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<?php

class Student {
    public $id_number;
    public $name;
    public $year_level;
    public $course;

    // Constructor
    function __construct($id_number, $name, $year_level, $course) {
        $this->id_number = $id_number;
        $this->name = $name;
        $this->year_level = $year_level;
        $this->course = $course;
    }
}

// Create Student Objects
$student1 = new Student("2024-001", "Juan Dela Cruz", "1st Year", "BSIT");
$student2 = new Student("2024-002", "Maria Santos", "2nd Year", "BSCS");
$student3 = new Student("2024-003", "Pedro Reyes", "3rd Year", "BSIS");

?>

<h2>Student Information</h2>

<table>
    <tr>
        <th>ID Number</th>
        <th>Name</th>
        <th>Year Level</th>
        <th>Course</th>
    </tr>

    <tr>
        <td><?php echo $student1->id_number; ?></td>
        <td><?php echo $student1->name; ?></td>
        <td><?php echo $student1->year_level; ?></td>
        <td><?php echo $student1->course; ?></td>
    </tr>

    <tr>
        <td><?php echo $student2->id_number; ?></td>
        <td><?php echo $student2->name; ?></td>
        <td><?php echo $student2->year_level; ?></td>
        <td><?php echo $student2->course; ?></td>
    </tr>

    <tr>
        <td><?php echo $student3->id_number; ?></td>
        <td><?php echo $student3->name; ?></td>
        <td><?php echo $student3->year_level; ?></td>
        <td><?php echo $student3->course; ?></td>
    </tr>
</table>

</body>
</html>