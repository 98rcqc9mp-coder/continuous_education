<?php
require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare("SELECT * FROM courses ORDER BY start_date DESC");
$stmt->execute();
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الدورات</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;600;800&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Cairo',sans-serif;
    background:#0e1621;
    color:#fff;
}

/* الخلفية */
.bg{
    position:fixed;
    inset:0;
    background:url("assets/img/bg.jpg") center/cover no-repeat;
    filter:brightness(.4);
    z-index:-1;
}

/* عنوان */
.page-title{
    font-weight:800;
    letter-spacing:1px;
}

/* البحث */
.search{
    border-radius:50px;
    padding:16px 25px;
    font-size:18px;
    background:rgba(255,255,255,.15);
    border:none;
    color:#fff;
}
.search::placeholder{color:#ddd;}
.search:focus{
    background:rgba(255,255,255,.22);
    box-shadow:none;
    color:#fff;
}

/* الكارد */
.card-course{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(16px);
    border-radius:24px;
    padding:30px;
    height:100%;
    transition:.35s ease;
    animation:fadeUp .7s ease both;
}

.card-course:hover{
    transform:translateY(-12px) scale(1.01);
    box-shadow:0 40px 80px rgba(0,0,0,.65);
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px)}
    to{opacity:1; transform:translateY(0)}
}

/* زر التفاصيل */
.btn-details{
    background:linear-gradient(135deg,#facc15,#f59e0b);
    border:none;
    color:#000;
    font-weight:700;
    border-radius:40px;
    padding:12px;
    transition:.3s;
}

.btn-details:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(0,0,0,.5);
}

/* نصوص */
.card-course p{
    opacity:.9;
    margin-bottom:8px;
    font-size:15px;
}
</style>
</head>

<body dir="rtl">

<div class="bg"></div>

<div class="container mt-5">

<h2 class="text-center mb-5 page-title">📚 الدورات التدريبية</h2>

<!-- البحث -->
<div class="row mb-5">
    <div class="col-md-6 mx-auto">
        <input type="text"
               id="search"
               class="form-control search text-center"
               placeholder="🔍 ابحث عن دورة تدريبية">
    </div>
</div>

<!-- الكروت -->
<div class="row" id="courseList">

<?php if(count($courses) == 0): ?>
    <p class="text-center fs-5">لا توجد دورات حالياً</p>
<?php endif; ?>

<?php foreach($courses as $course): ?>
<div class="col-md-4 mb-4 course-card">
    <div class="card-course">

        <h5 class="fw-bold mb-3">
            <?= htmlspecialchars($course['course_name']); ?>
        </h5>

        <p>📅 البداية: <?= $course['start_date']; ?></p>
        <p>⏳ عدد الأيام: <?= $course['days_count']; ?></p>

        <a href="course_details.php?id=<?= $course['id']; ?>"
           class="btn btn-details w-100 mt-4">
            عرض التفاصيل
        </a>

    </div>
</div>
<?php endforeach; ?>

</div>
</div>

<script>
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    document.querySelectorAll(".course-card").forEach(card=>{
        card.style.display =
            card.innerText.toLowerCase().includes(value)
            ? "block" : "none";
    });
});
</script>

</body>
</html>
