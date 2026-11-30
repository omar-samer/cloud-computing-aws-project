<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course</title>
    <link rel="stylesheet" type="text/css" href="<?php echo htmlspecialchars($s3_css_url); ?>">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Add New Course</h1>

        <form action="submit_course.php" method="POST">
            <label for="course_code">Course Code:</label>
            <input type="text" id="course_code" name="course_code" required>

            <label for="course_name">Course Name:</label>
            <input type="text" id="course_name" name="course_name" required>

            <label for="course_description">Course Description:</label>
            <textarea id="course_description" name="course_description"></textarea>

            <label for="instructor_name">Instructor Name:</label>
            <input type="text" id="instructor_name" name="instructor_name">

            <input type="submit" value="Add Course">
        </form>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
