<?php
session_start();
include "config.php";

if (isset($_POST['add_course'])) {

    $courses_name = $_POST['courses_name'];
    $instructor = $_POST['instructor'];
    $action = $_POST['action'];

    if (empty($courses_name) || empty($courses_code)) {
        echo "<script>alert('Please fill all required fields!');</script>";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM courses WHERE course_code='$course_code'");

        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Course already exists!');</script>";
        } else {

            $query = "INSERT INTO courses (course_name, course_code, description)
                      VALUES ($course_name, $instractor, $category, $status, $action)";

            if (mysqli_query($conn, $query)) {
                echo "<script>
                        alert('Course added successfully!');
                        window.location.href='courses.php';
                      </script>";
                exit();
            } else {
                echo "<script>alert('Failed to add course!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course | StudyLearn</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #4facfe, #00f2fe);
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            padding: 35px;
            width: 400px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 18px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            width: 100%;
            padding: 10px;
            resize: none;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 6px;
            margin-bottom: 18px;
            font-size: 14px;
            height: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4facfe;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #00c6ff;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
        }

        .back:hover {
            color: #000;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Add New Course</h2>

    <form method="POST">

        <input type="text" name="course_name" placeholder="Enter course name" required>

        <input type="text" name="instructor" placeholder="Enter instructor" required>

        <input name="action" placeholder="action"></input>

        <button type="submit" name="add_course">Add Course</button>

    </form>

    <a href="index.php" class="back">Back to Dashboard</a>

</div>

</body>
</html>