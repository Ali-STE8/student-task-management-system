<?php
session_start();
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="dashboard-grid">

        <div class="panel">
            <h2>Login</h2>
            <p>Access your student task dashboard.</p>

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

                <button type="submit">Login</button>
            </form>

            <div class="actions">
                <a class="btn" href="register.php">Create Account</a>
                <a class="btn" href="index.php">Home</a>
            </div>
        </div>

        <div class="panel">
            <h2>Why Use This System?</h2>

            <div class="task-card">
                <strong>Organized Work</strong>
                <p>Keep all academic tasks in one place.</p>
            </div>

            <div class="task-card">
                <strong>Better Productivity</strong>
                <p>Track deadlines and task status easily.</p>
            </div>

            <div class="task-card">
                <strong>Secure Access</strong>
                <p>Each student accesses only their own tasks.</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>