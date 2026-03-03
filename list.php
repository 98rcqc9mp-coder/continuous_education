<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

/* جلب الدورات مع عدد المسجلين */
$stmt = $pdo->query("
    SELECT c.*, 
           COUNT(cp.participant_id) AS registered_count
    FROM courses c
    LEFT JOIN course_participants cp 
        ON c.id = cp.course_id
    GROUP BY c.id
    ORDER BY c.id DESC
");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>قائمة الدورات</title>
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
    border-radius:28px;
    padding:35px;
    box-shadow:0 20px 50px rgba(0,0,0,.35);
    color:#fff;
}
.table{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
}
.table thead{
    background:#1f2937;
    color:#fff;
}
.btn-glass{
    background:rgba(255,255,255,.25);
    border:1px solid rgba(255,255,255,.35);
    border-radius:16px;
    padding:10px 22px;
    color:#fff;
    text-decoration:none;
    transition:.25s;
    margin:2px;
}
.btn-glass:hover{
    background:#fff;
    color:#000;
    transform:translateY(-3px);
}
.btn-action{
    padding:6px 14px;
    border-radius:14px;
    font-size:14px;
}
</style>
</head>

<body dir="rtl">

<div class="overlay">
<div class="glass">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>📚 إدارة الدورات التدريبية</h4>
    <div>
        <a href="../dashboard.php" class="btn-glass">⬅ لوحة التحكم</a>
        <a href="add.php" class="btn-glass">➕ إضافة دورة</a>
    </div>
</div>

<table class="table table-bordered table-hover text-center align-middle">

<thead>
<tr>
    <th>#</th>
    <th>اسم الدورة</th>
    <th>مدير الدورة</th>
    <th>المحاضر</th>
    <th>البداية</th>
    <th>النهاية</th>
    <th>الأيام</th>
    <th>الحالة</th>
    <th>نسبة المشاركين</th>
    <th>التحكم</th>
</tr>
</thead>

<tbody>

<?php if(count($courses) > 0): ?>
<?php foreach($courses as $c): ?>
<tr>

<td><?= $c['id'] ?></td>
<td><?= htmlspecialchars($c['course_name']) ?></td>
<td><?= htmlspecialchars($c['course_manager']) ?></td>
<td><?= htmlspecialchars($c['lecturer']) ?></td>
<td><?= $c['start_date'] ?></td>
<td><?= $c['end_date'] ?></td>
<td><?= $c['days_count'] ?></td>

<!-- الحالة -->
<td>
<?php
$today = date("Y-m-d");

if ($today < $c['start_date']) {
    $status = "قيد التسجيل";
    $badge = "bg-warning";
}
elseif ($today >= $c['start_date'] && $today <= $c['end_date']) {
    $status = "جارية";
    $badge = "bg-success";
}
else {
    $status = "منتهية";
    $badge = "bg-danger";
}
?>
<span class="badge <?= $badge ?> p-2"><?= $status ?></span>
</td>

<!-- نسبة المشاركين -->
<td>
<?php
$max = $c['max_participants'];
$current = $c['registered_count'];

if ($max && $max > 0) {
    $percentage = min(100, round(($current / $max) * 100));
} else {
    $percentage = 0;
}
?>

<div class="progress mb-1" style="height:20px;">
    <div class="progress-bar 
        <?php
        if ($percentage < 50) echo "bg-success";
        elseif ($percentage < 80) echo "bg-warning";
        else echo "bg-danger";
        ?>"
        style="width: <?= $percentage ?>%">
        <?= $percentage ?>%
    </div>
</div>

<small class="text-dark fw-bold">
👥 <?= $current ?> مشارك 
من أصل <?= $max ?: "غير محدد" ?>
</small>

<?php if ($percentage >= 100 && $max > 0): ?>
<div class="text-danger fw-bold mt-1">🚫 مكتملة</div>
<?php endif; ?>

</td>

<td>
<a class="btn btn-info btn-action"
   href="participants.php?course_id=<?= $c['id'] ?>">
   👥
</a>

<a class="btn btn-success btn-action"
   href="attachments.php?course_id=<?= $c['id'] ?>">
   📂
</a>

<a class="btn btn-warning btn-action"
   href="edit.php?id=<?= $c['id'] ?>">
   ✏
</a>

<a class="btn btn-danger btn-action"
   href="delete.php?id=<?= $c['id'] ?>"
   onclick="return confirm('هل أنت متأكد من الحذف؟');">
   🗑
</a>
</td>

</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="10">لا توجد دورات</td>
</tr>
<?php endif; ?>

</tbody>
</table>

</div>
</div>

</body>
</html>