<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>Modify Student Appointment</title>
    <link rel="stylesheet" type="text/css" href="css/Dashboard.css">
</head>

<body>

    <?php include 'php/header.php'; ?>
    
    <h1>Modify Student Appointment Time</h1>
    <p>Select a new date and time to reschedule the student's appointment and send a notification.</p>
    <hr/>
    <form onsubmit="return sendModifiedAppointment()">
        <label for="studentName">Student Name:</label><br>
        <input type="text" id="studentName" readonly><br><br>

        <label for="studentId">University ID:</label><br>
        <input type="text" id="studentId" readonly><br><br>

        <label for="newDate">New Date:</label><br>
        <input type="date" id="newDate" required><br><br>

        <label for="newTime">New Time:</label><br>
        <input type="time" id="newTime" required><br><br>

        <label for="advisorNote">Note to Student (Optional):</label><br>
        <textarea id="advisorNote" rows="3" cols="35" placeholder="e.g., Rescheduled due to department meeting."></textarea><br><br>

        <input type="submit" value="Save & Send to Student">
        <a href="AdvisorDashboard.php"><input type="button" value="Cancel"></a>
    </form>

    <script type="text/javascript" src="js/advisor_modify.js"></script>

<?php include 'php/footer.php'; ?>

</body>
</html>