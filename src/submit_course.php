<?php
require_once 'config.php';

$course_code        = isset($_POST['course_code']) ? trim($_POST['course_code']) : '';
$course_name        = isset($_POST['course_name']) ? trim($_POST['course_name']) : '';
$course_description = isset($_POST['course_description']) ? trim($_POST['course_description']) : '';
$instructor_name    = isset($_POST['instructor_name']) ? trim($_POST['instructor_name']) : '';

$success = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($course_code !== '' && $course_name !== '') {
        $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, course_description, instructor_name) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $course_code, $course_name, $course_description, $instructor_name);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error_message = "Error adding course: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Database prepare error: " . $conn->error;
        }
    } else {
        $error_message = "Course Code and Course Name are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course Status</title>
    <link rel="stylesheet" type="text/css" href="<?php echo htmlspecialchars($s3_css_url); ?>">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Add Course Status</h1>

        <?php if ($success): ?>
            <div class="success">Course added successfully!</div>
            <p>Code: <?php echo htmlspecialchars($course_code); ?></p>
            <p>Name: <?php echo htmlspecialchars($course_name); ?></p>
        <?php elseif (!empty($error_message)): ?>
            <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <p><a href="add_course_form.php">Add Another Course</a></p>
        <p><a href="index.php">Back to Home</a></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
