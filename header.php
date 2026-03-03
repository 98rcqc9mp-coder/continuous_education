<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>نظام التعليم المستمر</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;600;800&display=swap" rel="stylesheet">

<!-- ✅ ربط ملف CSS الخارجي (المهم جداً) -->
<link rel="stylesheet" href="/continuous_education/assets/css/style.css">

<style>
*{box-sizing:border-box}

body{
    font-family:'Cairo',sans-serif;
    margin:0;
    color:#fff;
}

/* ===== NAVBAR ===== */
.navbar{
    background:rgba(0,0,0,.65)!important;
    backdrop-filter:blur(10px);
}

.navbar-brand{
    font-weight:800;
    color:#ffc107!important;
}

.nav-link{
    color:#fff!important;
    font-weight:600;
    margin:5px 10px;
}

.nav-link:hover{
    color:#ffc107!important;
}

/* ===== MOBILE FIX ===== */
@media(max-width:768px){
    h1{font-size:26px}
    h2{font-size:22px}
    p{font-size:15px}
    .btn{width:100%; margin-bottom:10px}
}
</style>
</head>

<body dir="rtl">

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">

<a class="navbar-brand" href="index.php">
🎓 التعليم المستمر
</a>

<button class="navbar-toggler bg-light" type="button"
data-bs-toggle="collapse" data-bs-target="#navMenu">
☰
</button>

<div class="collapse navbar-collapse" id="navMenu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">الرئيسية</a>
</li>

<li class="nav-item">
<a class="nav-link" href="courses.php">الدورات</a>
</li>

<li class="nav-item">
<a class="nav-link btn btn-warning text-dark px-3 rounded-pill"
href="../auth/login.php">
دخول الإدارة
</a>
</li>

</ul>
</div>
</div>
</nav>

<div style="height:80px"></div>
