<?php
session_start();
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        header("Location: ../admin/dashboard.php");
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    background:url("../assets/img/login-bg.jpg") no-repeat center center/cover;
    overflow:hidden;
    font-family: "Segoe UI", Tahoma;
}

/* خلفية داكنة */
.overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.65);
}

/* شخصية الطالب */
.character{
    position:absolute;
    bottom:0;
    left:-300px;
    width:260px;
    animation: walk 3s ease forwards;
    z-index:5;
}

@keyframes walk{
    from{ left:-300px; }
    to{ left:50%; transform:translateX(-350px); }
}

/* صندوق الدخول */
.login-box{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%) scale(.8);
    width:380px;
    background:#fff;
    padding:40px;
    border-radius:22px;
    box-shadow:0 25px 70px rgba(0,0,0,.55);
    opacity:0;
    transition:1s ease;
}

.login-box.show{
    opacity:1;
    transform:translate(-50%,-50%) scale(1);
}

.login-box h4{
    text-align:center;
    font-weight:800;
    margin-bottom:25px;
}

.form-control{
    height:48px;
    border-radius:14px;
}

.btn-login{
    width:100%;
    height:48px;
    border-radius:14px;
    border:none;
    font-weight:bold;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(0,0,0,.35);
}

.footer{
    margin-top:25px;
    text-align:center;
    font-size:13px;
    color:#777;
}
</style>
</head>

<body>

<div class="overlay"></div>

<!-- 👨‍🎓 صورة الطالب -->
<img
    src="../assets/img/student.png"
    class="character"
    id="student"
/>

<!-- 🔐 تسجيل الدخول -->
<div class="login-box" id="loginBox">

    <h4>🎓 تسجيل الدخول</h4>

    <?php if($error): ?>
        <div class="alert alert-danger text-center">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label>اسم المستخدم</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn-login mt-2">
            دخول النظام
        </button>

    </form>

    <div class="footer">
        نظام إدارة التعليم المستمر © <?= date("Y") ?>
    </div>

</div>

<script>
/* بعد ما يخلص المشي تظهر واجهة الدخول */
setTimeout(() => {
    document.getElementById("loginBox").classList.add("show");
}, 3000);
</script>

</body>
</html>
