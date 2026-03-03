<?php
session_start();
header("Content-Type: text/html; charset=UTF-8");

require_once "../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT course_name FROM courses WHERE id=?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: list.php");
    exit;
}

/* تنفيذ الحذف */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['confirm'])) {
        $del = $pdo->prepare("DELETE FROM courses WHERE id=?");
        $del->execute([$id]);
    }

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>حذف دورة</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Cairo',sans-serif;
    background:linear-gradient(135deg,#fee2e2,#fff1f2);
}

.glass-box{
    max-width:650px;
    margin:80px auto;
    background:rgba(255,255,255,.85);
    backdrop-filter:blur(18px);
    border-radius:28px;
    padding:45px;
    box-shadow:0 25px 60px rgba(0,0,0,.18);
    text-align:center;
}

h3{
    font-weight:800;
    color:#991b1b;
    margin-bottom:25px;
}

.course-name{
    font-size:20px;
    font-weight:700;
    color:#1f2937;
    margin-bottom:30px;
}

.btn-danger-main{
    background:linear-gradient(135deg,#dc2626,#b91c1c);
    color:#fff;
    padding:14px 50px;
    border:none;
    border-radius:40px;
    font-weight:700;
    transition:.3s;
}

.btn-danger-main:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(220,38,38,.45);
}

.btn-back{
    background:#e5e7eb;
    border-radius:40px;
    padding:14px 40px;
    font-weight:600;
}
</style>
</head>

<body>

<div class="glass-box">

<h3>⚠️ تأكيد حذف الدورة</h3>

<p class="course-name">
هل أنت متأكد من حذف الدورة التالية؟
</p>

<div class="alert alert-danger fw-bold">
<?= htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8'); ?>
</div>

<form method="post" class="mt-4">

    <button name="confirm" class="btn-danger-main">
        🗑 نعم، احذف الدورة
    </button>

    <br><br>

    <a href="list.php" class="btn btn-back">
        ⬅ إلغاء والرجوع
    </a>

</form>

</div>

</body>
</html>
