<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'message' => 'Invalid request']);
    exit;
}

$studentId = trim($_POST['studentId'] ?? '');
$newDate   = trim($_POST['newDate'] ?? '');
$newTime   = trim($_POST['newTime'] ?? '');

if ($studentId === '' || $newDate === '' || $newTime === '') {
    echo json_encode(['ok' => false, 'message' => 'Missing required fields']);
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE appointments SET appointment_date = ?, appointment_time = ? WHERE student_id = ?"
);
mysqli_stmt_bind_param($stmt, "sss", $newDate, $newTime, $studentId);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['ok' => true, 'affected' => mysqli_stmt_affected_rows($stmt)]);
} else {
    echo json_encode(['ok' => false, 'message' => mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>