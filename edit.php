<?php
session_start();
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

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: list.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $pdo->prepare("
        UPDATE courses SET
        course_name=?,
        course_manager=?,
        lecturer=?,
        start_date=?,
        end_date=?,
        days_count=?,
        lecture_time=?,
        course_type=?,
        platform=?,
        location=?,
        max_participants=?,
        executing_entity=?,
        axes=?
        WHERE id=?
    ");

    $stmt->execute([
        $_POST['course_name'],
        $_POST['course_manager'],
        $_POST['lecturer'],
        $_POST['start_date'],
        $_POST['end_date'],
        $_POST['days_count'],
        $_POST['lecture_time'],
        $_POST['course_type'],
        $_POST['platform'] ?? null,
        $_POST['location'],
        $_POST['max_participants'],
        $_POST['executing_entity'],
        $_POST['axes'],
        $id
    ]);

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل الدورة</title>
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
    padding:45px;
}
.glass{
    background:rgba(255,255,255,.18);
    backdrop-filter:blur(15px);
    border-radius:30px;
    padding:40px;
    max-width:900px;
    margin:auto;
    box-shadow:0 25px 60px rgba(0,0,0,.45);
    color:#fff;
}
.form-control, textarea{
    border-radius:16px;
    padding:14px;
}
label{
    font-weight:600;
    margin-bottom:6px;
}
.btn-glass{
    background:rgba(255,255,255,.25);
    border:1px solid rgba(255,255,255,.35);
    border-radius:18px;
    padding:12px 30px;
    color:#fff;
    text-decoration:none;
    transition:.25s;
}
.btn-glass:hover{
    background:#fff;
    color:#000;
    transform:translateY(-3px);
}
</style>
</head>

<body dir="rtl">

<div class="overlay">
<div class="glass">

<h4 class="mb-4">✏ تعديل بيانات الدورة</h4>

<form method="post">

<div class="mb-3">
<label>اسم الدورة</label>
<input type="text" name="course_name"
class="form-control"
value="<?= htmlspecialchars($course['course_name']) ?>" required>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>مدير الدورة</label>
<input type="text" name="course_manager"
class="form-control"
value="<?= htmlspecialchars($course['course_manager']) ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>محاضر الدورة</label>
<input type="text" name="lecturer"
class="form-control"
value="<?= htmlspecialchars($course['lecturer']) ?>" required>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>تاريخ البداية</label>
<input type="date" name="start_date"
class="form-control"
value="<?= $course['start_date'] ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>تاريخ النهاية</label>
<input type="date" name="end_date"
class="form-control"
value="<?= $course['end_date'] ?>" required>
</div>
</div>

<div class="mb-3">
<label>عدد أيام الدورة</label>
<input type="number" name="days_count"
class="form-control"
value="<?= $course['days_count'] ?>" required>
</div>

<div class="mb-3">
<label>وقت المحاضرة</label>
<input type="text" name="lecture_time"
class="form-control"
value="<?= htmlspecialchars($course['lecture_time']) ?>">
</div>

<div class="mb-3">
<label>نوع الدورة</label>
<select name="course_type" class="form-control" id="courseType">
<option value="حضوري" <?= $course['course_type']=='حضوري'?'selected':'' ?>>حضوري</option>
<option value="الكتروني" <?= $course['course_type']=='الكتروني'?'selected':'' ?>>الكتروني</option>
</select>
</div>

<div class="mb-3" id="platformBox">
<label>المنصة</label>
<select name="platform" class="form-control">
<option value="Zoom" <?= $course['platform']=='Zoom'?'selected':'' ?>>Zoom</option>
<option value="Google Meet" <?= $course['platform']=='Google Meet'?'selected':'' ?>>Google Meet</option>
</select>
</div>

<div class="mb-3">
<label>مكان الدورة</label>
<input type="text" name="location"
class="form-control"
value="<?= htmlspecialchars($course['location']) ?>">
</div>

<div class="mb-3">
<label>الحد الأقصى للمشاركين</label>
<input type="number" name="max_participants"
class="form-control"
value="<?= $course['max_participants'] ?>">
</div>

<div class="mb-3">
<label>الجهة المنفذة</label>
<input type="text" name="executing_entity"
class="form-control"
value="<?= htmlspecialchars($course['executing_entity']) ?>">
</div>

<div class="mb-3">
<label>محاور الدورة</label>
<textarea name="axes" rows="5"
class="form-control"><?= htmlspecialchars($course['axes']) ?></textarea>
</div>

<div class="text-center mt-4">
<button class="btn-glass me-3">💾 حفظ التعديلات</button>
<a href="list.php" class="btn-glass">⬅ رجوع</a>
</div>

</form>

</div>
</div>

<script>
document.getElementById("courseType").addEventListener("change", function(){
    const box = document.getElementById("platformBox");
    box.style.display = (this.value === "الكتروني") ? "block" : "none";
});
</script>

</body>
</html>