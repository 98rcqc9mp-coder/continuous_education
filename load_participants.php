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

echo "<table class='table table-bordered table-striped'>";
echo "<thead>
<tr>
<th>#</th>
<th>الاسم</th>
<th>الجنس</th>
<th>الجهة</th>
</tr>
</thead><tbody>";

$i=1;

foreach($participants as $row){

/* ===== تحديد اسم الحقل تلقائياً ===== */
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

echo "</tbody></table>";
?>