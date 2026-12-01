<?php
session_start();
require 'db.php';

if (isset($_POST['ID'])) {

    $id = $_POST['ID'];
    $password = $_POST['Password'];

    if (empty($id) || empty($password)) {
        echo "Please fill in all required fields";
        exit();
    }

    $sql = "SELECT * FROM Students WHERE student_id = '$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['student_id']   = $row['student_id'];
            $_SESSION['student_name'] = $row['full_name'];

            header("Location: ../BookingPage.php");
            exit();
        } else {
            echo "Incorrect password";
        }
    } else {
        echo "Student ID not found";
    }

    mysqli_close($conn);
}
?>