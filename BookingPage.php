<?php
session_start();
require_once "php/db.php";

$message = "";

if (isset($_POST["book_appointment"])) {

    $advisor = $_POST["advisor"] ?? "";

    if ($advisor == "Dr. Sarah") {
        $day = $_POST["sarah_day"] ?? "";
        $time = $_POST["sarah_time"] ?? "";
    }
    elseif ($advisor == "Dr. Norah") {
        $day = $_POST["norah_day"] ?? "";
        $time = $_POST["norah_time"] ?? "";
    }
    elseif ($advisor == "Dr. Amal") {
        $day = $_POST["amal_day"] ?? "";
        $time = $_POST["amal_time"] ?? "";
    }
    else {
        $day = "";
        $time = "";
    }

    if ($advisor != "" && $day != "" && $time != "") {

        $student_name = $_SESSION['student_name'] ?? 'Student';
        $student_id = $_SESSION['student_id'] ?? '000000000';
        $reason = 'Academic Advising';

        $sql = "INSERT INTO appointments (student_name, student_id, advisor_name, appointment_date, appointment_time, reason, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Pending')";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "ssssss", $student_name, $student_id, $advisor, $day, $time, $reason);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Appointment booked successfully!";
        } else {
            $message = "Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
    else {
        $message = "Please select an advisor.";
    }
}

if (isset($_POST['delete_appointment'])) {
    $id = $_POST['delete_id'];

    $sql = "DELETE FROM appointments WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Appointment deleted successfully.";
    } else {
        $message = "Error deleting appointment.";
    }

    mysqli_stmt_close($stmt);
}

if (isset($_POST['update_appointment'])) {
    $id = $_POST['update_id'];
    $status = $_POST['new_status'];

    $sql = "UPDATE appointments SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Appointment updated successfully.";
    } else {
        $message = "Error updating appointment.";
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Book an Appointment</title>
        <link rel="stylesheet" href="css/Booking.css">
        <script src="js/Booking.js" defer></script>
    </head>
<body>
    <?php include "php/header.php"; ?>

<p> Schedule a meeting with your academic advisor to get guidance and support.</p>
<form method="POST" action="">
    <h2>Book Your Appointment</h2>
    <?php if ($message != "") { echo "<p><strong>" . htmlspecialchars($message) . "</strong></p>"; } ?>

<table>
    <tr>
        <th>Academic Advisor</th>
        <th>Select Advisor</th>
        <th>Available Day</th>
        <th>Available Time</th>
    </tr>

    <tr>
        <td class="advisor-name">Dr. Sarah</td>
        <td>
            <input type="radio" name="advisor" value="Dr. Sarah">
        </td>
        <td>
            <select name="sarah_day">
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
            </select>
        </td>
        <td>
            <select name="sarah_time">
                <option>10:00 AM</option>
                <option>11:00 AM</option>
                <option>01:00 PM</option>
            </select>
        </td>
    </tr>

    <tr>
        <td class="advisor-name">Dr. Norah</td>
        <td>
            <input type="radio" name="advisor" value="Dr. Norah">
        </td>
        <td>
            <select name="norah_day">
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
            </select>
        </td>
        <td>
            <select name="norah_time">
                <option>10:00 AM</option>
                <option>11:00 AM</option>
                <option>01:00 PM</option>
            </select>
        </td>
    </tr>

    <tr>
        <td class="advisor-name">Dr. Amal</td>
        <td>
            <input type="radio" name="advisor" value="Dr. Amal">
        </td>
        <td>
            <select name="amal_day">
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
            </select>
        </td>
        <td>
            <select name="amal_time">
                <option>10:00 AM</option>
                <option>11:00 AM</option>
                <option>01:00 PM</option>
            </select>
        </td>
    </tr>
</table>
<div id="bookingDetails">
    <h3>Appointment Summary</h3>
    <p>Please select an academic advisor.</p>
</div>

    <h2>Confirm Appointment</h2>
    <p>Review your appointment details and send the request.</p>

    <input type="submit" name="book_appointment" value="Send Appointment Request">
</form>

<h2>My Appointment Requests</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Advisor</th>
    <th>Day</th>
    <th>Time</th>
    <th>Status</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['advisor_name'] ?? '') . "</td>";
    echo "<td>" . htmlspecialchars($row['appointment_date'] ?? '') . "</td>";
    echo "<td>" . htmlspecialchars($row['appointment_time'] ?? '') . "</td>";
    echo "<td>" . htmlspecialchars($row['status'] ?? '') . "</td>";
    echo "</tr>";
}
?>
</table>

<h2>Delete Appointment</h2>

<form method="POST">
    <label>Appointment ID:</label>
    <input type="number" name="delete_id" required>
    <input type="submit" name="delete_appointment" value="Delete">
</form>

<h2>Update Appointment</h2>

<form method="POST">
    <label>Appointment ID:</label>
    <input type="number" name="update_id" required>

    <label>New Status:</label>
    <select name="new_status">
        <option value="Pending">Pending</option>
        <option value="Accepted">Accepted</option>
        <option value="Rejected">Rejected</option>
    </select>

    <input type="submit" name="update_appointment" value="Update">
</form>

<h2>Search Appointment</h2>

<form method="POST">
    <label>Appointment ID:</label>
    <input type="number" name="search_id" required>
    <input type="submit" name="search_appointment" value="Search">
</form>

<?php
if (isset($_POST['search_appointment'])) {
    $id = $_POST['search_id'];

    $sql = "SELECT * FROM appointments WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        echo "<p>ID: " . $row['id'] . "</p>";
        echo "<p>Advisor: " . htmlspecialchars($row['advisor_name'] ?? '') . "</p>";
        echo "<p>Day: " . htmlspecialchars($row['appointment_date'] ?? '') . "</p>";
        echo "<p>Time: " . htmlspecialchars($row['appointment_time'] ?? '') . "</p>";
        echo "<p>Status: " . htmlspecialchars($row['status'] ?? '') . "</p>";
    } else {
        echo "Appointment not found.";
    }

    mysqli_stmt_close($stmt);
}
?>
</body>

</html>