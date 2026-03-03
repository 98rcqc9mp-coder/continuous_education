<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الخروج</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    background:url("../assets/img/login-bg.jpg") no-repeat center center/cover;
    font-family:"Segoe UI",Tahoma;
    overflow:hidden;
}

.overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.65);
}

.box{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:420px;
    background:#fff;
    padding:45px;
    border-radius:25px;
    text-align:center;
    box-shadow:0 30px 80px rgba(0,0,0,.6);
    animation:fadeIn .9s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translate(-50%,-40%)}
    to{opacity:1; transform:translate(-50%,-50%)}
}

.icon{
    font-size:60px;
    margin-bottom:15px;
}

.progress{
    height:6px;
    border-radius:20px;
    overflow:hidden;
}

.progress-bar{
    animation:load 3s linear forwards;
}

@keyframes load{
    from{width:0%}
    to{width:100%}
}

.footer{
    margin-top:20px;
    font-size:13px;
    color:#777;
}
</style>
</head>

<body>

<div class="overlay"></div>

<div class="box">

    <div class="icon">✅</div>

    <h4 class="mb-3">تم تسجيل الخروج بنجاح</h4>

    <p class="text-muted">
        سيتم تحويلك إلى صفحة تسجيل الدخول تلقائياً
    </p>

    <div class="progress mt-4">
        <div class="progress-bar bg-primary"></div>
    </div>

    <div class="footer">
        نظام إدارة التعليم المستمر © <?= date("Y") ?>
    </div>

</div>

<script>
setTimeout(() => {
    window.location.href = "login.php";
}, 3000);
</script>

</body>
</html>
