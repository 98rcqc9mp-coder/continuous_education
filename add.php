<?php
session_start();
require_once "../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

/* تنظيف الاسم */
function cleanFileName($filename){
    return preg_replace('/[^a-zA-Z0-9._-]/','_', $filename);
}

/* رفع PDF */
function uploadFile($input,$prefix,$dir){

    if(empty($_FILES[$input]['name'])) return "";

    $ext=strtolower(pathinfo($_FILES[$input]['name'],PATHINFO_EXTENSION));
    if($ext!="pdf") return "";

    $name=time()."_".$prefix."_".cleanFileName($_FILES[$input]['name']);
    $target=$dir.$name;

    if(move_uploaded_file($_FILES[$input]['tmp_name'],$target)){
        return $name;
    }
    return "";
}

/* حفظ البيانات */
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $course_name      = $_POST['course_name'];
    $course_manager   = $_POST['course_manager'];
    $lecturer         = $_POST['lecturer'];
    $lecturer_hours   = $_POST['lecturer_hours'];

    $start_date       = $_POST['start_date'];
    $end_date         = $_POST['end_date'];
    $days_count       = $_POST['days_count'];
    $lecture_time     = $_POST['lecture_time'];

    $course_plan_type = $_POST['course_plan_type'];
    $course_category  = $_POST['course_category'];
    $course_type      = $_POST['course_type'];

    $platform         = $_POST['platform'] ?? null;
    $location         = $_POST['location'];

    $participation_fee= $_POST['participation_fee'];
    $beneficiary      = $_POST['beneficiary'];
    $target_group     = $_POST['target_group'];

    $max_participants = $_POST['max_participants'];
    $status           = $_POST['status'];

    if($course_type==="حضوري"){
        $platform=null;
    }

    $uploadDir="../../attachments/uploads/";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0777,true);
    }

    $admin_order   = uploadFile("admin_order_file","admin",$uploadDir);
    $form_file     = uploadFile("form_file","form",$uploadDir);
    $curriculum    = uploadFile("curriculum_file","curriculum",$uploadDir);
    $executing_pdf = uploadFile("executing_entity_file","entity",$uploadDir);
    $axes_pdf      = uploadFile("axes_file","axes",$uploadDir);

    $stmt=$pdo->prepare("
        INSERT INTO courses(
            course_name,
            course_manager,
            lecturer,
            lecturer_hours,
            start_date,
            end_date,
            days_count,
            lecture_time,
            course_plan_type,
            course_category,
            course_type,
            platform,
            location,
            participation_fee,
            beneficiary,
            target_group,
            max_participants,
            status,
            admin_order_file,
            form_file,
            curriculum_file,
            executing_entity_file,
            axes_file
        )
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $course_name,
        $course_manager,
        $lecturer,
        $lecturer_hours,
        $start_date,
        $end_date,
        $days_count,
        $lecture_time,
        $course_plan_type,
        $course_category,
        $course_type,
        $platform,
        $location,
        $participation_fee,
        $beneficiary,
        $target_group,
        $max_participants,
        $status,
        $admin_order,
        $form_file,
        $curriculum,
        $executing_pdf,
        $axes_pdf
    ]);

    header("Location:list.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة دورة</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:url("/continuous_education/assets/img/dashboard-bg.jpg") no-repeat center fixed;
background-size:cover;
font-family:"Segoe UI";
}
.overlay{background:rgba(0,0,0,.35);min-height:100vh;padding:45px;}
.glass{
background:rgba(255,255,255,.18);
backdrop-filter:blur(16px);
border-radius:30px;
padding:45px;
max-width:950px;
margin:auto;
color:#fff;
}
.form-control{border-radius:18px;padding:14px;}
.file-box{
background:rgba(255,255,255,.15);
padding:18px;
border-radius:18px;
margin-bottom:18px;
}
.btn-glass{
background:rgba(255,255,255,.25);
border:1px solid rgba(255,255,255,.35);
border-radius:20px;
padding:14px 35px;
color:#fff;
text-decoration:none;
}
.btn-glass:hover{background:#fff;color:#000;}
label{font-weight:600;margin-bottom:6px;}
</style>
</head>

<body>

<div class="overlay">
<div class="glass">

<h4 class="mb-4">➕ إضافة دورة جديدة</h4>

<form method="post" enctype="multipart/form-data">

<label>اسم الدورة</label>
<input name="course_name" class="form-control mb-3" required>

<label>مدير الدورة</label>
<input name="course_manager" class="form-control mb-3" required>

<label>محاضر الدورة</label>
<input name="lecturer" class="form-control mb-3" required>

<label>عدد ساعات المحاضر</label>
<input type="number" name="lecturer_hours" class="form-control mb-3">

<div class="row">
<div class="col-md-6">
<label>تاريخ البداية</label>
<input type="date" name="start_date" class="form-control mb-3">
</div>
<div class="col-md-6">
<label>تاريخ النهاية</label>
<input type="date" name="end_date" class="form-control mb-3">
</div>
</div>

<label>عدد أيام الدورة</label>
<input type="number" name="days_count" class="form-control mb-3">

<label>وقت المحاضرة</label>
<input name="lecture_time" class="form-control mb-3">

<label>نوع الدورة (الإدراج)</label>
<select name="course_plan_type" class="form-control mb-3">
<option>مخطط</option>
<option>مضاف</option>
</select>

<label>تصنيف الدورة</label>
<select name="course_category" class="form-control mb-3">
<option>دورة</option>
<option>ورشة</option>
<option>مخصص</option>
</select>

<label>نوع التنفيذ</label>
<select name="course_type" id="courseType" class="form-control mb-3">
<option value="حضوري">حضوري</option>
<option value="الكتروني">الكتروني</option>
</select>

<div id="locationBox">
<label>مكان الدورة</label>
<input name="location" class="form-control mb-3">
</div>

<div id="onlineSection" style="display:none;">
<label>نوع البرنامج</label>
<select name="platform" class="form-control mb-3">
<option>Zoom</option>
<option>Google Meet</option>
</select>

<label>رابط المحاضرة</label>
<div class="d-flex gap-2 mb-3">
<input type="url" id="meetingLink" name="location" class="form-control">
<button type="button" id="openLinkBtn" class="btn btn-light">🔗 فتح</button>
</div>
</div>

<label>أجور المشاركة</label>
<input name="participation_fee" class="form-control mb-3">

<label>الجهة المستفيدة</label>
<select name="beneficiary" class="form-control mb-3">
<option>قطاع حكومي</option>
<option>قطاع خاص</option>
<option>افراد</option>
</select>

<label>فئة الأفراد المستهدفة</label>
<select name="target_group" class="form-control mb-3">
<option>تدريسيين</option>
<option>موظفين</option>
</select>

<label>الحد الأقصى للمشاركين</label>
<input type="number" name="max_participants" class="form-control mb-3">

<label>حالة الدورة</label>
<select name="status" class="form-control mb-3">
<option>قيد التسجيل</option>
<option>جارية</option>
<option>منتهية</option>
</select>

<div class="file-box">
<label>الأمر الإداري (PDF)</label>
<input type="file" name="admin_order_file" class="form-control">
</div>

<div class="file-box">
<label>استمارة الدورة (PDF)</label>
<input type="file" name="form_file" class="form-control">
</div>

<div class="file-box">
<label>منهاج الدورة (PDF)</label>
<input type="file" name="curriculum_file" class="form-control">
</div>

<div class="file-box">
<label>الجهة المنفذة (PDF)</label>
<input type="file" name="executing_entity_file" class="form-control">
</div>

<div class="file-box">
<label>محاور الدورة (PDF)</label>
<input type="file" name="axes_file" class="form-control">
</div>

<div class="text-center mt-4">
<button class="btn-glass me-3">💾 حفظ الدورة</button>
<a href="list.php" class="btn-glass">⬅ رجوع</a>
</div>

</form>
</div>
</div>

<script>
const courseType=document.getElementById("courseType");
const onlineSection=document.getElementById("onlineSection");
const locationBox=document.getElementById("locationBox");
const openLinkBtn=document.getElementById("openLinkBtn");
const meetingLink=document.getElementById("meetingLink");

courseType.addEventListener("change",function(){
if(this.value==="الكتروني"){
onlineSection.style.display="block";
locationBox.style.display="none";
}else{
onlineSection.style.display="none";
locationBox.style.display="block";
}
});

openLinkBtn.addEventListener("click",function(){
const link=meetingLink.value.trim();
if(link!==""){
window.open(link,"_blank");
}else{
alert("ادخل رابط المحاضرة اولاً");
}
});

courseType.dispatchEvent(new Event("change"));
</script>

</body>
</html>