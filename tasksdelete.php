<?php
require_once "incconfig.php";
require_login();

$id = $_POST["id"];

$pdo->prepare("DELETE FROM tasks WHERE id=? AND user_id=?")
    ->execute([$id, $_SESSION["user_id"]]);

header("Location: tasksindex.php");
exit;
