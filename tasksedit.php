<?php
require_once "incconfig.php";
require_login();

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION["user_id"]]);
$task = $stmt->fetch();

if (!$task) {
    header("Location: tasksindex.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $due = $_POST["due_date"] ?: NULL;

    $pdo->prepare("UPDATE tasks SET title=?, description=?, due_date=? WHERE id=? AND user_id=?")
        ->execute([$title, $desc, $due, $id, $_SESSION["user_id"]]);

    header("Location: tasksindex.php");
    exit;
}

include "incheader.php";
?>

<h3>Sửa công việc</h3>

<form method="POST">
    <input name="title" class="form-control mb-2" value="<?= e($task['title']) ?>">
    <textarea name="description" class="form-control mb-2"><?= e($task['description']) ?></textarea>
    <input type="date" name="due_date" class="form-control mb-2" value="<?= $task['due_date'] ?>">
    <button class="btn btn-primary">Cập nhật</button>
</form>

<?php include "incfooter.php"; ?>
