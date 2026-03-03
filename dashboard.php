<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$totalCourses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalParticipants = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
$todayCourses = $pdo->query("SELECT COUNT(*) FROM courses WHERE start_date = CURDATE()")->fetchColumn();

$todayList = $pdo->query("SELECT course_name FROM courses WHERE start_date = CURDATE()")->fetchAll();

$upcomingList = $pdo->query("
    SELECT course_name, start_date FROM courses
    WHERE start_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نظام إدارة التعليم المستمر</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:"Segoe UI",Tahoma;
    background:url("/continuous_education/assets/img/dashboard-bg.jpg") no-repeat center center fixed;
    background-size:cover;
    color:#fff;
    transition:.3s;
}
.overlay{
    background:rgba(0,0,0,.65);
    min-height:100vh;
    padding:35px;
    position:relative;
    overflow:hidden;
}
#particles-js{
    position:absolute;
    width:100%;
    height:100%;
    top:0;
    left:0;
    z-index:0;
}
.content{ position:relative; z-index:2; }

.glass{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(16px);
    border-radius:20px;
    padding:28px;
    box-shadow:0 20px 60px rgba(0,0,0,.6);
    margin-bottom:25px;
}

.small-alert-box{ padding:15px !important; }
.small-alert-box h5{ font-size:16px; margin-bottom:10px; }

.card-box{
    background:linear-gradient(135deg,#2563eb,#1e40af);
    border-radius:22px;
    padding:32px;
    text-align:center;
    transition:.4s;
    cursor:pointer;
}
.card-box:hover{ transform:translateY(-8px) scale(1.05); }

.btn-glass{
    border:none;
    border-radius:25px;
    padding:15px 18px;
    font-weight:600;
    text-decoration:none;
    display:block;
    color:#fff;
    transition:.3s;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    box-shadow:0 10px 25px rgba(0,0,0,.5);
}
.btn-glass:hover{ transform:translateY(-5px); }

.counter{ font-size:40px; font-weight:bold; }

body.light-mode{
    background:#f1f5f9 !important;
    color:#111 !important;
}
body.light-mode .overlay{ background:rgba(255,255,255,.85); }
body.light-mode .glass{ background:rgba(255,255,255,.7); color:#111; }
</style>
</head>

<body dir="rtl">
<div class="overlay">
<div id="particles-js"></div>

<div class="content">

<!-- العنوان -->
<div class="glass text-center">
    <h3>نظام إدارة التعليم المستمر</h3>
    <button id="themeToggle" class="btn btn-light mt-3">🌙 تبديل الوضع</button>
</div>

<!-- التنبيهات -->
<div class="glass small-alert-box">
    <h5>🔔 التنبيهات</h5>

    <div class="row">
        <div class="col-md-6">
            <div class="alert alert-info">
                <strong>📅 اليوم:</strong>
                <ul>
                    <?php foreach($todayList as $c): ?>
                        <li><?= $c['course_name'] ?></li>
                    <?php endforeach; ?>
                    <?php if(count($todayList)==0): ?>
                        <li>لا توجد</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="alert alert-warning">
                <strong>⏰ القادمة:</strong>
                <ul>
                    <?php foreach($upcomingList as $c): ?>
                        <li><?= $c['course_name'] ?> (<?= $c['start_date'] ?>)</li>
                    <?php endforeach; ?>
                    <?php if(count($upcomingList)==0): ?>
                        <li>لا توجد</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- الإحصائيات -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card-box">
            <div class="counter" data-target="<?= $totalCourses ?>">0</div>
            <span>📚 عدد الدورات</span>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-box">
            <div class="counter" data-target="<?= $totalParticipants ?>">0</div>
            <span>👥 عدد المشاركين</span>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-box">
            <div class="counter" data-target="<?= $todayCourses ?>">0</div>
            <span>📅 دورات اليوم</span>
        </div>
    </div>
</div>

<!-- الأزرار -->
<div class="glass">
<div class="row text-center">

    <div class="col-md-3 mb-3">
        <a href="courses/add.php" class="btn-glass">➕ إضافة دورة</a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="courses/list.php" class="btn-glass">📋 عرض الدورات</a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="participants/add.php" class="btn-glass">👤 إضافة مشارك</a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="participants/list.php" class="btn-glass">🔍 بحث المشتركين</a>
    </div>

    <!-- ✅ زر الإحصائيات الجديد -->
    <div class="col-md-3 mb-3">
        <a href="statistics/index.php"
           class="btn-glass"
           style="background:linear-gradient(135deg,#06b6d4,#0e7490);">
            📈 الإحصائيات
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="reports/index.php"
           class="btn-glass"
           style="background:linear-gradient(135deg,#f59e0b,#d97706);">
            📊 التقارير
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="../auth/logout.php"
           class="btn-glass"
           style="background:linear-gradient(135deg,#ef4444,#b91c1c);">
            🚪 تسجيل الخروج
        </a>
    </div>

</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<script>
particlesJS("particles-js", {
    particles:{
        number:{ value:80 },
        size:{ value:3 },
        move:{ speed:3 },
        line_linked:{ enable:true, distance:150, color:"#ffffff", opacity:0.4, width:1 },
        opacity:{ value:0.6 }
    }
});

document.querySelectorAll('.counter').forEach(counter=>{
    const target = +counter.getAttribute('data-target');
    let count = 0;
    const speed = target / 60;

    function update(){
        count += speed;
        if(count < target){
            counter.innerText = Math.floor(count);
            requestAnimationFrame(update);
        } else {
            counter.innerText = target;
        }
    }
    update();
});

const toggleBtn = document.getElementById("themeToggle");

if(localStorage.getItem("theme")==="light"){
    document.body.classList.add("light-mode");
}

toggleBtn.addEventListener("click", ()=>{
    document.body.classList.toggle("light-mode");
});
</script>

</body>
</html>