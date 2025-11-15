<?php
require_once "incconfig.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = trim($_POST["username"]);
    $p = $_POST["password"];

    if (strlen($u) < 3) {
        $error = "Username quá ngắn!";
    } else if (strlen($p) < 6) {
        $error = "Password tối thiểu 6 ký tự!";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username=?");
        $check->execute([$u]);

        if ($check->fetch()) {
            $error = "Username đã tồn tại!";
        } else {
            $hash = password_hash($p, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)")
                ->execute([$u, $hash]);

            header("Location: authlogin.php");
            exit;
        }
    }
}
?>

<?php include "incheader.php"; ?>

<h3>Đăng ký</h3>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <input name="username" class="form-control mb-2" placeholder="Username">
    <input name="password" type="password" class="form-control mb-2" placeholder="Password">
    <button class="btn btn-success">Đăng ký</button>
</form>

<?php include "incfooter.php"; ?>
