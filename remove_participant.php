<?php
require_once "../../config/db.php";

$course_id = $_GET['course_id'];
$participant_id = $_GET['participant_id'];

$stmt = $pdo->prepare("
    DELETE FROM course_participants
    WHERE course_id=? AND participant_id=?
");
$stmt->execute([$course_id, $participant_id]);

header("Location: participants.php?course_id=".$course_id);
exit;
