<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password)
            VALUES ('$username', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        $success = "Registration successful! You can now login.";
    } else {
        $error = "Username already exists or registration failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="dashboard-grid">

        <div class="panel">
            <h2>Create Account</h2>
            <p>Register to start managing your academic tasks.</p>

            <?php if (isset($success)) { ?>
                <div class="task-card">
                    <strong><?php echo $success; ?></strong>
                </div>
            <?php } ?>

            <?php if (isset($error)) { ?>
                <div class="task-card">
                    <strong><?php echo $error; ?></strong>
                </div>
            <?php } ?>

            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" required>

                <label>Password:</label>
                <input type="password" name="password" required>

                <button type="submit">Register</button>
            </form>

            <div class="actions">
                <a class="btn" href="login.php">Login</a>
                <a class="btn" href="index.php">Home</a>
            </div>
        </div>

        <div class="panel">
            <h2>System Benefits</h2>

            <div class="task-card">
                <strong>Simple Interface</strong>
                <p>Easy for students to use without technical knowledge.</p>
            </div>

            <div class="task-card">
                <strong>Academic Planning</strong>
                <p>Helps students plan assignments, exams, and deadlines.</p>
            </div>

            <div class="task-card">
                <strong>Progress Monitoring</strong>
                <p>Admins can monitor student progress through task records.</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>