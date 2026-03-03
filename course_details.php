<?php
require_once "../config/db.php";
include "header.php";

$id = $_GET['id'] ?? 0;

/* جلب الدورة */
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    echo "<div class='container mt-5 alert alert-danger'>الدورة غير موجودة</div>";
    exit;
}
?>

<div class="container mt-4">

<div class="card-glass">

    <h2><?= htmlspecialchars($course['course_name']); ?></h2>

    <div class="course-info">
        <p>👤 <strong>مدير الدورة:</strong>
            <?= htmlspecialchars($course['course_manager']); ?>
        </p>

        <p>🎤 <strong>المحاضر:</strong>
            <?= htmlspecialchars($course['lecturer']); ?>
        </p>

        <p>📅 <strong>من:</strong>
            <?= $course['start_date']; ?>
            — <strong>إلى:</strong>
            <?= $course['end_date']; ?>
        </p>

        <p>⏳ <strong>عدد الأيام:</strong>
            <?= $course['days_count']; ?>
        </p>
    </div>

    <hr>

    <div class="course-axes">
        <h5>📘 محاور الدورة</h5>
        <p><?= nl2br(htmlspecialchars($course['axes'])); ?></p>
    </div>

    <hr>

    <div class="attachments">

        <h5>📎 مرفقات الدورة</h5>

        <?php if (!empty($course['admin_order_file'])): ?>
            <a target="_blank"
               href="/continuous_education/attachments/uploads/<?= htmlspecialchars($course['admin_order_file']); ?>">
                📄 الأمر الإداري
            </a>
        <?php endif; ?>

        <?php if (!empty($course['form_file'])): ?>
            <a target="_blank"
               href="/continuous_education/attachments/uploads/<?= htmlspecialchars($course['form_file']); ?>">
                📝 استمارة الدورة
            </a>
        <?php endif; ?>

        <?php if (!empty($course['curriculum_file'])): ?>
            <a target="_blank"
               href="/continuous_education/attachments/uploads/<?= htmlspecialchars($course['curriculum_file']); ?>">
                📚 منهاج الدورة
            </a>
        <?php endif; ?>

        <?php
        if (
            empty($course['admin_order_file']) &&
            empty($course['form_file']) &&
            empty($course['curriculum_file'])
        ):
        ?>
            <p class="text-muted mt-3">لا توجد مرفقات لهذه الدورة</p>
        <?php endif; ?>

    </div>

</div>

</div>

</body>
</html>
