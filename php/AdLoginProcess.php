<?php
session_start();
require 'db.php';

if (isset($_POST['email'])) {

    $email    = $_POST['email'];
    $password = $_POST['Password'];

    if (empty($email) || empty($password)) {
        echo "Please fill in all required fields";
        exit();
    }

    $sql = "SELECT * FROM Advisors WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['advisor_id']   = $row['id'];
            $_SESSION['advisor_name'] = $row['full_name'];

            header("Location: ../AdvisorDashboard.php");
            exit();
        } else {
            echo "Incorrect password";
        }
    } else {
        echo "Email not found";
    }

    mysqli_close($conn);
}
?>