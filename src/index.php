<?php
require_once 'config.php';

// Fetch all registered users ordered by newest first
$users_result = $conn->query("SELECT id, name, email FROM users ORDER BY id DESC");

// Fetch all available courses ordered by newest first
$courses_result = $conn->query("SELECT course_id, course_code, course_name, course_description, instructor_name FROM courses ORDER BY course_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration System</title>
    <!-- Primary stylesheet served from Amazon S3 bucket (mybucsyom) with local fallback -->
    <link rel="stylesheet" type="text/css" href="<?php echo htmlspecialchars($s3_css_url); ?>">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h1>User Registration System</h1>

        <div style="text-align: center; margin-bottom: 20px;">
            <a href="add_course_form.php" class="button-link">Add New Course</a>
        </div>

        <h2>Register User</h2>
        <form action="add_user.php" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <input type="submit" value="Register">
        </form>

        <h2>All Registered Users</h2>
        <ul>
            <?php if ($users_result && $users_result->num_rows > 0): ?>
                <?php while ($user = $users_result->fetch_assoc()): ?>
                    <li>
                        <span class="user-info">ID: <?php echo (int)$user['id']; ?></span>
                        <strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?> |
                        <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li>No registered users found.</li>
            <?php endif; ?>
        </ul>

        <hr>

        <h2>Available Courses</h2>
        <ul>
            <?php if ($courses_result && $courses_result->num_rows > 0): ?>
                <?php while ($course = $courses_result->fetch_assoc()): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?></strong>
                        <?php if (!empty($course['instructor_name'])): ?>
                            <span class="course-instructor">Instructor: <?php echo htmlspecialchars($course['instructor_name']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($course['course_description'])): ?>
                            <p class="course-desc"><em><?php echo htmlspecialchars($course['course_description']); ?></em></p>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li>No courses available yet.</li>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>
<?php $conn->close(); ?>
