<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

$sql = "SELECT tasks.*, users.username 
        FROM tasks 
        JOIN users ON tasks.user_id = users.id
        ORDER BY tasks.deadline ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="top-bar">
        <div>
            <h2>Admin Panel</h2>
            <p>Monitor all student tasks and academic progress.</p>
        </div>

        <div class="actions">
            <a class="btn" href="dashboard.php">Dashboard</a>
            <a class="btn" href="logout.php">Logout</a>
        </div>
    </div>

    <div class="panel">
        <h3>All Student Tasks</h3>

        <div class="task-list">
            <?php while ($task = mysqli_fetch_assoc($result)) { ?>

                <div class="task-card">
                    <strong><?php echo $task['title']; ?></strong>

                    <p><strong>Student:</strong> <?php echo $task['username']; ?></p>
                    <p><?php echo $task['description']; ?></p>
                    <p><strong>Deadline:</strong> <?php echo $task['deadline']; ?></p>
                    <p><strong>Status:</strong> <?php echo $task['status']; ?></p>
                </div>

            <?php } ?>
        </div>
    </div>

</div>

</body>
</html>