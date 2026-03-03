<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$report = $_GET['report'] ?? '';
$from   = $_GET['from'] ?? '';
$to     = $_GET['to'] ?? '';
$search = $_GET['search'] ?? '';

$result = [];

if($report){

    $where=[];
    $params=[];

    /* فلترة التاريخ الصحيحة */
    if(!empty($from) && !empty($to)){
        $where[]="(start_date <= ? AND end_date >= ?)";
        $params[]=$to;
        $params[]=$from;
    }

    /* البحث */
    if(!empty($search)){
        $where[]="course_name LIKE ?";
        $params[]="%$search%";
    }

    /* نوع التقرير */
    switch($report){

        case "completed":
            $where[]="end_date < CURDATE()";
        break;

        case "running":
            $where[]="start_date <= CURDATE() AND end_date >= CURDATE()";
        break;

        case "upcoming":
            $where[]="start_date > CURDATE()";
        break;

        case "not_completed":
            $where[]="end_date >= CURDATE()";
        break;
    }

    $sql="SELECT id,course_name,start_date,end_date,status FROM courses";

    if($where){
        $sql.=" WHERE ".implode(" AND ",$where);
    }

    $sql.=" ORDER BY start_date DESC";

    $stmt=$pdo->prepare($sql);
    $stmt->execute($params);
    $result=$stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نظام التقارير</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:url("../../assets/img/dashboard-bg.jpg") no-repeat center fixed;
background-size:cover;
font-family:"Segoe UI";
margin:0;
}

.overlay{
background:rgba(0,0,0,.35);
min-height:100vh;
padding:45px;
}

.glass{
background:rgba(255,255,255,.18);
backdrop-filter:blur(16px);
border-radius:30px;
padding:45px;
max-width:1100px;
margin:auto;
color:#fff;
}

.form-control{
border-radius:18px;
padding:14px;
}

.btn-glass{
background:rgba(255,255,255,.25);
border:1px solid rgba(255,255,255,.35);
border-radius:20px;
padding:14px 25px;
color:#fff;
text-decoration:none;
transition:.3s;
}

.btn-glass:hover{
background:#fff;
color:#000;
}

table{
background:#fff;
color:#000;
border-radius:15px;
overflow:hidden;
}

label{
font-weight:600;
margin-bottom:6px;
}

</style>
</head>

<body>

<div class="overlay">
<div class="glass">

<h4 class="mb-4">📊 نظام التقارير</h4>

<form method="GET">

<div class="row">

<div class="col-md-3">
<label>نوع التقرير</label>
<select name="report" class="form-control mb-3" required>
<option value="">اختر</option>
<option value="completed">الدورات المنجزة</option>
<option value="running">قيد التنفيذ</option>
<option value="upcoming">القادمة</option>
<option value="not_completed">غير المنجزة</option>
</select>
</div>

<div class="col-md-2">
<label>من</label>
<input type="date" name="from" value="<?= $from ?>" class="form-control mb-3">
</div>

<div class="col-md-2">
<label>الى</label>
<input type="date" name="to" value="<?= $to ?>" class="form-control mb-3">
</div>

<div class="col-md-3">
<label>بحث</label>
<input type="text" name="search"
value="<?= htmlspecialchars($search) ?>"
placeholder="اسم الدورة..."
class="form-control mb-3">
</div>

<div class="col-md-2 d-flex align-items-end">
<button class="btn-glass w-100">🔎 بحث</button>
</div>

</div>

</form>

<?php if(!empty($result)): ?>

<table class="table table-bordered text-center mt-4">

<thead class="table-dark">
<tr>
<th>#</th>
<th>اسم الدورة</th>
<th>تاريخ البداية</th>
<th>تاريخ النهاية</th>
<th>الحالة</th>
<th>المشاركين</th>
</tr>
</thead>

<tbody>

<?php foreach($result as $i=>$row): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= htmlspecialchars($row['course_name']) ?></td>
<td><?= $row['start_date'] ?></td>
<td><?= $row['end_date'] ?></td>
<td><?= $row['status'] ?></td>

<td>
<a class="btn btn-success btn-sm"
href="participants_report.php?course_id=<?= intval($row['id']) ?>">
👥 عرض المشاركين
</a>
</td>

</tr>
<?php endforeach; ?>

</tbody>
</table>

<?php elseif($report): ?>

<div class="alert alert-warning text-center mt-4">
لا توجد نتائج
</div>

<?php endif; ?>

<div class="text-center mt-4">
<a href="../dashboard.php" class="btn-glass">⬅ رجوع</a>
</div>

</div>
</div>

</body>
</html>