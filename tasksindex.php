<?php
require_once "incconfig.php";
require_login();

$user = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user]);
$tasks = $stmt->fetchAll();

include "incheader.php";
?>

<h3>Danh sách công việc</h3>
<a href="taskscreate.php" class="btn btn-success mb-3">+ Thêm công việc</a>

<?php if (!$tasks): ?>
<div class="alert alert-info">Chưa có công việc nào.</div>
<?php endif; ?>

<div class="row g-3">
<?php foreach ($tasks as $t): ?>
    <div class="col-md-6">
        <div class="card p-3">
            <h5><?= e($t["title"]) ?></h5>
            <p><?= e($t["description"]) ?></p>
            <p><small>Hạn: <?= $t["due_date"] ?: "Không có" ?></small></p>

            <div class="d-flex gap-2">
                <a href="tasksedit.php?id=<?= $t["id"] ?>" class="btn btn-primary btn-sm">Sửa</a>

                <form method="POST" action="tasksdelete.php" onsubmit="return confirm('Xóa?');">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php include "incfooter.php"; ?>
