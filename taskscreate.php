<?php
require_once "incconfig.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $due  = $_POST["due_date"] ?: NULL;

    $pdo->prepare("INSERT INTO tasks (title, description, due_date, user_id) VALUES (?, ?, ?, ?)")
        ->execute([$title, $desc, $due, $_SESSION["user_id"]]);

    header("Location: tasksindex.php");
    exit;
}

include "incheader.php";
?>

<h3>Thêm công việc</h3>

<form method="POST">
    <input name="title" class="form-control mb-2" placeholder="Tiêu đề">
    <textarea name="description" class="form-control mb-2" placeholder="Mô tả"></textarea>
    <input name="due_date" type="date" class="form-control mb-2">
    <button class="btn btn-success">Lưu</button>
</form>

<?php include "incfooter.php"; ?>
