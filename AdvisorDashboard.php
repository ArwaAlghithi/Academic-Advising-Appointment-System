<?php
require_once 'php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_id'], $_POST['new_status'])) {
    $action_id = (int)$_POST['action_id'];
    $new_status = $_POST['new_status'];

    $stmt = mysqli_prepare($conn, "UPDATE appointments SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_status, $action_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: AdvisorDashboard.php");
    exit;
}

$pending_result = mysqli_query($conn, "SELECT * FROM appointments WHERE LOWER(status) = 'pending' ORDER BY id DESC");
$confirmed_result = mysqli_query($conn, "SELECT * FROM appointments WHERE LOWER(status) IN ('confirmed', 'approved', 'accepted') ORDER BY id DESC");
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>Advisor Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/Dashboard.css">
</head>

<body>

<?php include 'php/header.php'; ?>

    <img src="images/uoh-buildingOverlay.webp" alt="University of Hail"  />

    <h1>Advisor Dashboard</h1>
    <p>Welcome, Dr. Sara Alotaibi</p>

    <h3>Advisor Guidelines & Tasks</h3>
    <ul>
        <li>Review incoming student advising requests promptly.</li>
        <li>Click <strong>Modify</strong> to propose a new appointment time if the requested slot is unavailable.</li>
        <li>Confirmed appointments will appear in your daily schedule below.</li>
    </ul>

    <hr/>

    <h2>1. Pending Appointment Requests</h2>
    <p>Review and respond to new appointment requests from students.</p>

    <table border="1">
        <tr>
            <th>Student Name</th>
            <th>University ID</th>
            <th>Requested Date & Time</th>
            <th>Reason</th>
            <th>Action</th>
        </tr>

        <?php if ($pending_result && mysqli_num_rows($pending_result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($pending_result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['student_name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['student_id'] ?? ''); ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['appointment_date'] ?? ''); ?><br>
                        <?php echo htmlspecialchars($row['appointment_time'] ?? ''); ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['reason'] ?? ''); ?></td>
                    <td>
                        <input type="button" value="Accept" class="btn-accept" onclick="updateStatus(<?php echo (int)$row['id']; ?>, 'confirmed', 'Accept appointment for <?php echo htmlspecialchars($row['student_name'] ?? 'Student', ENT_QUOTES); ?>?')"/>
                        <input type="button" value="Reject" class="btn-reject" onclick="updateStatus(<?php echo (int)$row['id']; ?>, 'rejected', 'Reject appointment for <?php echo htmlspecialchars($row['student_name'] ?? 'Student', ENT_QUOTES); ?>?')"/>
                        <a href="modify.php?student=<?php echo urlencode($row['student_name'] ?? ''); ?>&id=<?php echo urlencode($row['student_id'] ?? ''); ?>">
                            <input type="button" value="Modify" class="btn-modify"/>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No pending appointment requests.</td>
            </tr>
        <?php endif; ?>
    </table>

    <hr>

    <h2>2. Your Confirmed Appointments</h2>
    <p>View your today's approved appointments.</p>

    <table border="1">
        <tr>
            <th>Student Name</th>
            <th>Date & Time</th>
            <th>Reason</th>
            <th>Status</th>
        </tr>

        <?php if ($confirmed_result && mysqli_num_rows($confirmed_result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($confirmed_result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['student_name'] ?? ''); ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['appointment_date'] ?? ''); ?><br>
                        <?php echo htmlspecialchars($row['appointment_time'] ?? ''); ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['reason'] ?? ''); ?></td>
                    <td>
                        <input type="checkbox" checked disabled/> Confirmed
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No confirmed appointments yet.</td>
            </tr>
        <?php endif; ?>
    </table>

    <form id="statusForm" method="POST" style="display:none;">
        <input type="hidden" name="action_id" id="action_id">
        <input type="hidden" name="new_status" id="new_status">
    </form>

    <script>
        function updateStatus(id, status, msg) {
            if (confirm(msg)) {
                document.getElementById('action_id').value = id;
                document.getElementById('new_status').value = status;
                document.getElementById('statusForm').submit();
            }
        }
    </script>

<?php include 'php/footer.php'; ?>

</body>
</html>