 <?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$course_id = $_GET['course_id'] ?? null;

if (!$course_id) {
    header("Location: list.php");
    exit;
}

/* جلب الدورة */
$stmt = $pdo->prepare("
    SELECT c.*, COUNT(cp.participant_id) AS registered_count
    FROM courses c
    LEFT JOIN course_participants cp 
        ON c.id = cp.course_id
    WHERE c.id = ?
");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: list.php");
    exit;
}

$max = $course['max_participants'];
$current = $course['registered_count'];
$isFull = ($max && $current >= $max);

/* إضافة مشارك */
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$isFull) {

    $participant_id = $_POST['participant_id'];

    $check = $pdo->prepare("
        SELECT 1 FROM course_participants
        WHERE course_id=? AND participant_id=?
    ");
    $check->execute([$course_id, $participant_id]);

    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("
            INSERT INTO course_participants
            (course_id, participant_id)
            VALUES (?,?)
        ");
        $stmt->execute([$course_id, $participant_id]);
    }

    header("Location: participants.php?course_id=$course_id");
    exit;
}

/* جلب المشاركين */
$stmt = $pdo->query("SELECT * FROM participants ORDER BY full_name");
$participants = $stmt->fetchAll();

/* المشاركون المسجلون */
$stmt = $pdo->prepare("
    SELECT p.*
    FROM participants p
    JOIN course_participants cp 
        ON p.id = cp.participant_id
    WHERE cp.course_id = ?
");
$stmt->execute([$course_id]);
$linkedParticipants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>مشاركو الدورة</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body dir="rtl" class="p-4">

<h4>👥 مشاركو دورة: <?= htmlspecialchars($course['course_name']) ?></h4>

<hr>

<?php if ($isFull): ?>
<div class="alert alert-danger text-center fw-bold">
🚫 الدورة مكتملة ولا يمكن إضافة مشاركين جدد
</div>
<?php endif; ?>

<p>
عدد المسجلين: <?= $current ?> 
/ <?= $max ?: "غير محدد" ?>
</p>

<form method="post" class="row mb-4">

<div class="col-md-8">
<select name="participant_id" class="form-control" required <?= $isFull ? 'disabled' : '' ?>>
<option value="">اختر مشارك</option>
<?php foreach($participants as $p): ?>
<option value="<?= $p['id'] ?>">
<?= $p['full_name'] ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-4">
<button class="btn btn-primary w-100" <?= $isFull ? 'disabled' : '' ?>>
➕ إضافة
</button>
</div>

</form>

<hr>

<h5>📋 المشاركون المسجلون</h5>

<table class="table table-bordered text-center align-middle">
<tr>
<th>#</th>
<th>الاسم</th>
<th>الشهادة</th>
<th>حذف</th>
</tr>

<?php foreach($linkedParticipants as $i => $p): ?>
<tr>
<td><?= $i+1 ?></td>

<td><?= htmlspecialchars($p['full_name']) ?></td>

<td>
<a href="certificate.php?course_id=<?= $course_id ?>&participant_id=<?= $p['id'] ?>"
class="btn btn-success btn-sm"
target="_blank">
🎓 شهادة
</a>
</td>

<td>
<a href="remove_participant.php?course_id=<?= $course_id ?>&participant_id=<?= $p['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('حذف المشترك؟')">
🗑
</a>
</td>

</tr>
<?php endforeach; ?>

</table>

<a href="list.php" class="btn btn-secondary mt-3">
⬅ رجوع
</a>

</body>
</html>