<?php
require_once "incconfig.php";
require_login();

$user = $_SESSION["user_id"];

$total = $pdo->query("SELECT COUNT(*) FROM tasks WHERE user_id=$user")->fetchColumn();

$status = $pdo->query("
    SELECT status, COUNT(*) c FROM tasks 
    WHERE user_id=$user GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$pending = $status["pending"] ?? 0;
$in_progress = $status["in_progress"] ?? 0;
$completed = $status["completed"] ?? 0;

$dueSoon = $pdo->query("
    SELECT COUNT(*) FROM tasks 
    WHERE user_id=$user 
      AND due_date IS NOT NULL 
      AND due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
")->fetchColumn();

$recent = $pdo->query("
    SELECT * FROM tasks WHERE user_id=$user ORDER BY created_at DESC LIMIT 5
")->fetchAll();

include "incheader.php";
?>

<h2>Dashboard</h2>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card p-3"><h6>Tổng công việc</h6><h2><?= $total ?></h2></div></div>
    <div class="col-md-3"><div class="card p-3"><h6>Pending</h6><h2><?= $pending ?></h2></div></div>
    <div class="col-md-3"><div class="card p-3"><h6>In Progress</h6><h2><?= $in_progress ?></h2></div></div>
    <div class="col-md-3"><div class="card p-3"><h6>Completed</h6><h2><?= $completed ?></h2></div></div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Công việc sắp đến hạn (7 ngày)</h5>
            <h3><?= $dueSoon ?></h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h5>Công việc mới nhất</h5>
            <ul class="list-group">
                <?php foreach($recent as $r): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <div>
                            <strong><?= e($r["title"]) ?></strong><br>
                            <small><?= $r["due_date"] ?: "Không có hạn" ?></small>
                        </div>
                        <a href="tasksedit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Sửa</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?php include "incfooter.php"; ?>
