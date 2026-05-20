<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$task_id = $_GET['id'];

$sql = "SELECT * FROM tasks WHERE id='$task_id' AND user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$task = mysqli_fetch_assoc($result);

if (!$task) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    $update_sql = "UPDATE tasks 
                   SET title='$title', description='$description', deadline='$deadline', status='$status'
                   WHERE id='$task_id' AND user_id='$user_id'";

    mysqli_query($conn, $update_sql);

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="panel">
        <h2>Edit Task</h2>
        <p>Update task information and status.</p>

        <form method="POST">
            <label>Task Title:</label>
            <input type="text" name="title" value="<?php echo $task['title']; ?>" required>

            <label>Description:</label>
            <textarea name="description"><?php echo $task['description']; ?></textarea>

            <label>Deadline:</label>
            <input type="date" name="deadline" value="<?php echo $task['deadline']; ?>" required>

            <label>Status:</label>
            <select name="status">
                <option value="Pending" <?php if ($task['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="Completed" <?php if ($task['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
            </select>

            <div class="actions">
                <button type="submit">Update Task</button>
                <a class="btn" href="dashboard.php">Back</a>
            </div>
        </form>
    </div>

</div>

</body>
</html>