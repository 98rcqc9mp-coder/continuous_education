<?php
require_once __DIR__."/../../config/db.php";

$type = $_GET['type'] ?? 'all';

$sql="SELECT * FROM participants";

if($type=='male')
    $sql.=" WHERE gender='ذكر'";
elseif($type=='female')
    $sql.=" WHERE gender='أنثى'";
elseif($type=='inside')
    $sql.=" WHERE inside_university='داخل'";
elseif($type=='outside')
    $sql.=" WHERE inside_university='خارج'";

$stmt=$pdo->query($sql);
$participants=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>قائمة المشاركين</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:url("../../assets/img/dashboard-bg.jpg") no-repeat center fixed;
background-size:cover;
font-family:"Segoe UI";
}

.overlay{
background:rgba(0,0,0,.35);
min-height:100vh;
padding:45px;
}

/* نفس صندوق إضافة الدورة */
.glass{
background:rgba(255,255,255,.18);
backdrop-filter:blur(16px);
border-radius:30px;
padding:45px;
max-width:950px;
margin:auto;
color:#fff;
}

/* نفس عنوان إضافة الدورة */
.page-title{
font-weight:600;
margin-bottom:30px;
}

table{
background:#fff;
color:#000;
border-radius:18px;
overflow:hidden;
}

.btn-glass{
background:rgba(255,255,255,.25);
border:1px solid rgba(255,255,255,.35);
border-radius:20px;
padding:14px 35px;
color:#fff;
text-decoration:none;
transition:.3s;
}

.btn-glass:hover{
background:#fff;
color:#000;
}

</style>
</head>

<body>

<div class="overlay">
<div class="glass">

<h4 class="page-title">👥 قائمة المشاركين</h4>

<!-- الجدول -->
<div class="table-responsive">

<table class="table table-bordered table-striped text-center align-middle">

<thead class="table-dark">
<tr>
<th>#</th>
<th>الاسم</th>
<th>الجنس</th>
<th>الجهة</th>
</tr>
</thead>

<tbody>

<?php
$i=1;

foreach($participants as $row){

$name =
$row['name'] ??
$row['full_name'] ??
$row['participant_name'] ??
$row['student_name'] ??
$row['trainee_name'] ??
'---';

$gender = $row['gender'] ?? '---';
$inside = $row['inside_university'] ?? '---';

echo "<tr>
<td>".$i++."</td>
<td>".$name."</td>
<td>".$gender."</td>
<td>".$inside."</td>
</tr>";
}
?>

</tbody>
</table>

</div>

<!-- زر الرجوع بنفس التصميم -->
<div class="text-center mt-4">
<a href="../dashboard.php" class="btn-glass">⬅ رجوع</a>
</div>

</div>
</div>

</body>
</html>