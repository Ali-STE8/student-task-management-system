<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY deadline ASC";
$result = mysqli_query($conn, $sql);

$total_tasks = mysqli_num_rows($result);

$completed_query = mysqli_query($conn,
    "SELECT * FROM tasks 
     WHERE user_id='$user_id' 
     AND status='Completed'"
);

$completed_tasks = mysqli_num_rows($completed_query);
$pending_tasks = $total_tasks - $completed_tasks;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="top-bar">
        <div>
            <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
            <p>Manage your academic tasks and deadlines.</p>
        </div>

        <div class="actions">
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a class="btn" href="admin.php">Admin Panel</a>
            <?php } ?>
            <a class="btn" href="logout.php">Logout</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-box">
            <h3><?php echo $total_tasks; ?></h3>
            <p>Total Tasks</p>
        </div>

        <div class="stat-box">
            <h3><?php echo $completed_tasks; ?></h3>
            <p>Completed</p>
        </div>

        <div class="stat-box">
            <h3><?php echo $pending_tasks; ?></h3>
            <p>Pending</p>
        </div>
    </div>

    <div class="dashboard-grid">

        <div class="panel">
            <h3>Add New Task</h3>

            <form action="add_task.php" method="POST">
                <label>Task Title:</label>
                <input type="text" name="title" required>

                <label>Description:</label>
                <textarea name="description"></textarea>

                <label>Deadline:</label>
                <input type="date" name="deadline" required>

                <button type="submit">Add Task</button>
            </form>
        </div>

        <div class="panel">
            <h3>Your Tasks</h3>

            <div class="task-list">
                <?php while ($task = mysqli_fetch_assoc($result)) { ?>

                    <div class="task-card">
                        <strong><?php echo $task['title']; ?></strong>

                        <p><?php echo $task['description']; ?></p>

                        <p><strong>Deadline:</strong> <?php echo $task['deadline']; ?></p>

                        <p><strong>Status:</strong> <?php echo $task['status']; ?></p>

                        <div class="actions">
                            <a class="btn" href="edit_task.php?id=<?php echo $task['id']; ?>">Edit</a>
                            <a class="btn" href="complete_task.php?id=<?php echo $task['id']; ?>">Complete</a>
                            <a class="btn" href="delete_task.php?id=<?php echo $task['id']; ?>">Delete</a>
                        </div>
                    </div>

                <?php } ?>
            </div>
        </div>

    </div>

</div>

</body>
</html>