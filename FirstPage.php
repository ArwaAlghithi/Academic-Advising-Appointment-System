<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Academic Advising Appointment System</title>
    <link rel="stylesheet" type="text/css" href="css/FirstPage.css" />
    <script type="text/javascript" src="js/FirstPart1.js"></script>
</head>
<body onload="WelcomeMessage()">

    <?php include 'php/header.php'; ?>

    <!-- Welcome Section -->
    <div class="welcome">
    <div class="welcome-content">
        <h1>Academic Advising Appointment System </h1>
        <p>An easier way to connect students with their academic advisors.</p>
        <p>Book your academic advising appointment easily and conveniently.</p>
    </div>
    </div>

    <!-- Get Started Section --> 
    <div class="get_started">
        <h2>Get Started</h2>
        <p>Please select your role to continue.</p>

    </div>

    <div class="cards-container">

    <!-- Student Card -->
    <div class="student-card" onclick="StudentMassage()">

        <div class="card-icon">
            <svg viewBox="0 0 80 80" width="80" height="80">
                <path d="M5 28 L40 12 L75 28 L40 44 Z"
                      fill="none" stroke="#17649e"
                      stroke-width="4" stroke-linejoin="round"/>
                <path d="M18 35 V53 Q40 70 62 53 V35"
                      fill="none" stroke="#17649e"
                      stroke-width="4"/>
                <path d="M75 28 V49"
                      fill="none" stroke="#17649e"
                      stroke-width="3"/>
            </svg>
        </div>

        <div class="card-divider"></div>

        <div class="card-content">
            <h3>Student</h3>

            <p>Access your account and book an appointment
            with your academic advisor.</p>

            <a href="StudentPage.php">Login</a>
            <a href="StudentSignUp.php">Sign Up</a>
        </div>

    </div>

    <!-- Academic Advisor Card -->
    <div class="advisor-card" onclick="AdvisorMassage()">

        <div class="card-icon">
            <svg viewBox="0 0 80 80" width="80" height="80">
                <circle cx="31" cy="23" r="12"
                        fill="none" stroke="#17649e"
                        stroke-width="4"/>
                <circle cx="54" cy="28" r="10"
                        fill="none" stroke="#17649e"
                        stroke-width="4"/>
                <path d="M7 65 Q7 43 31 43 Q55 43 55 65 Z"
                      fill="none" stroke="#17649e"
                      stroke-width="4"/>
                <path d="M48 47 Q70 43 73 65"
                      fill="none" stroke="#17649e"
                      stroke-width="4"/>
            </svg>
        </div>

        <div class="card-divider"></div>

        <div class="card-content">
            <h3>Academic Advisor</h3>

            <p>Manage appointment requests, view schedules,
            and communicate with your students.</p>

            <a href="AdvisorPage.php">Login</a>
            <a href="AdvisorSignUp.php">Sign Up</a>
        </div>

    </div>
    

</div>
<section class="faq-section">

    <h2 class="section-title">Frequently Asked Questions</h2>

    <dl class="faq-list">
        <dt>Who can use this system?</dt>
        <dd>Students and academic advisors at the University of Ha'il.</dd>

        <dt>How can I book an appointment?</dt>
        <dd>Select an advisor and choose an available appointment.</dd>

        <dt>Can I cancel my appointment?</dt>
        <dd>Students can manage their appointment requests.</dd>
    </dl>

</section>

<?php include 'php/footer.php'; ?>

</body>
</html>