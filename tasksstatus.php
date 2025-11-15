<?php
require_once "incconfig.php";
require_login();

$id = $_POST["id"];
$status = $_POST["status"];

$allow = ["pending", "in_progress", "completed"];
if (!in_array($status, $allow)) die("Status không hợp lệ");

$pdo->prepare("UPDATE tasks SET status=? WHERE id=? AND user_id=?")
    ->execute([$status, $id, $_SESSION["user_id"]]);

header("Location: tasksindex.php");
exit;
