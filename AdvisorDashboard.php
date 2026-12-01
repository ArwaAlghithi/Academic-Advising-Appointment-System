<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>Advisor Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/Dashboard.css">
</head>

<body>

<?php include 'php/header.php'; ?>

    <img src="images/uoh-buildingOverlay.webp" alt="University of Hail" width="1200" height="200" />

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

        <tr>
            <td>Elaf Alharbi</td>
            <td>2024101234</td>
            <td>Wed, Oct 29, 2026<br>10:00 AM - 10:30 AM</td>
            <td>Academic advising about course plan</td>
            <td>
                <input type="button" value="Accept" class="btn-accept" onclick="alert('Appointment accepted for Elaf Alharbi.')"/>
                <input type="button" value="Reject" class="btn-reject" onclick="alert('Appointment rejected for Elaf Alharbi.')"/>
                <a href="modify.php?student=Elaf%20Alharbi&id=2024101234">
                    <input type="button" value="Modify" class="btn-modify"/>
                </a>
            </td>
        </tr>

        <tr>
            <td>Rana Al-Qahtani</td>
            <td>2024105678</td>
            <td>Thu, Oct 30, 2026<br>02:00 PM - 02:30 PM</td>
            <td>Course registration in next semester</td>
            <td>
                <input type="button" value="Accept" class="btn-accept" onclick="alert('Appointment accepted for Rana Al-Qahtani.')"/>
                <input type="button" value="Reject" class="btn-reject" onclick="alert('Appointment rejected for Rana Al-Qahtani.')"/>
                <a href="modify.php?student=Rana%20Al-Qahtani&id=2024105678">
                    <input type="button" value="Modify" class="btn-modify"/>
                </a>
            </td>
        </tr>

        <tr>
            <td>Nouf Al-Shahrani</td>
            <td>2024109012</td>
            <td>Fri, Oct 31, 2026<br>11:00 AM - 11:30 AM</td>
            <td>Academic plan in CSCE major</td>
            <td>
                <input type="button" value="Accept" class="btn-accept" onclick="alert('Appointment accepted for Nouf Al-Shahrani.')"/>
                <input type="button" value="Reject" class="btn-reject" onclick="alert('Appointment rejected for Nouf Al-Shahrani.')"/>
                <a href="modify.php?student=Nouf%20Al-Shahrani&id=2024109012">
                    <input type="button" value="Modify" class="btn-modify"/>
                </a>
            </td>
        </tr>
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

        <tr>
            <td>Dana Al-Fahad</td>
            <td>Mon, Oct 27, 2026<br>09:00 AM - 09:30 AM</td>
            <td>Course advising</td>
            <td>
                <input type="checkbox" checked/> Confirmed
            </td>
        </tr>
    </table>

<?php include 'php/footer.php'; ?>

</body>
</html>