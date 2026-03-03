<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$course_id = $_GET['course_id'] ?? 0;

/* جلب الدورة */
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    die("الدورة غير موجودة");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>مرفقات الدورة</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:url("/continuous_education/assets/img/dashboard-bg.jpg")
    no-repeat center center fixed;
    background-size:cover;
    font-family:"Segoe UI",Tahoma;
}

.overlay{
    background:rgba(0,0,0,.35);
    min-height:100vh;
    padding:40px;
}

.glass{
    background:rgba(255,255,255,.18);
    backdrop-filter:blur(14px);
    border-radius:25px;
    padding:35px;
    box-shadow:0 20px 50px rgba(0,0,0,.35);
    color:#fff;
}

.table{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
}

.table th{
    width:260px;
    background:#f1f5f9;
    font-weight:700;
}

.table td{
    vertical-align:middle;
}

.btn-glass{
    background:rgba(255,255,255,.25);
    border:1px solid rgba(255,255,255,.35);
    border-radius:14px;
    padding:10px 22px;
    color:#fff;
    text-decoration:none;
    transition:.25s;
}

.btn-glass:hover{
    background:#fff;
    color:#000;
    transform:translateY(-3px);
}

.btn-file{
    padding:10px 26px;
    border-radius:30px;
    font-weight:600;
    border:none;
    color:#fff;
}

.btn-admin{background:linear-gradient(135deg,#2563eb,#1e40af);}
.btn-form{background:linear-gradient(135deg,#16a34a,#15803d);}
.btn-cur{background:linear-gradient(135deg,#f59e0b,#d97706);}
</style>
</head>

<body dir="rtl">

<div class="overlay">

<div class="glass">

<!-- العنوان -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>📂 مرفقات دورة: <?= htmlspecialchars($course['course_name']) ?></h4>

    <a href="list.php" class="btn-glass">
        ⬅ رجوع
    </a>
</div>

<table class="table table-bordered text-center align-middle">

<tr>
    <th>محاور الدورة</th>
    <td style="white-space:pre-line">
        <?= nl2br(htmlspecialchars($course['axes'])) ?>
    </td>
</tr>

<tr>
    <th>الأمر الإداري</th>
    <td>
        <?php if(!empty($course['admin_order_file'])): ?>
            <a target="_blank"
               class="btn-file btn-admin"
               href="/continuous_education/attachments/uploads/<?= htmlspecialchars($course['admin_order_file']) ?>">
               📄 فتح الملف
            </a>
        <?php else: ?>
            <span class="text-muted">غير مرفوع</span>
        <?php endif; ?>
    </td>
</tr>

<tr>
    <th>استمارة الدورة</th>
    <td>
        <?php if(!empty($course['form_file'])): ?>
            <a target="_blank"
               class="btn-file btn-form"
               href="/continuous_education/attachments/uploads/<?= htmlspecialchars($course['form_file']) ?>">
               📄 فتح الملف
            </a>
        <?php else: ?>
            <span class="text-muted">غير مرفوعة</span>
        <?php endif; ?>
    </td>
</tr>

<tr>
    <th>منهاج الدورة</th>
    <td>
        <?php if(!empty($course['curriculum_file'])): ?>
            <a target="_blank"
               class="btn-file btn-cur"
               href="/continuous_education/attachments/uploads/<?= htmlspecialchars($course['curriculum_file']) ?>">
               📄 فتح الملف
            </a>
        <?php else: ?>
            <span class="text-muted">غير مرفوع</span>
        <?php endif; ?>
    </td>
</tr>

</table>

</div>
</div>

</body>
</html>
