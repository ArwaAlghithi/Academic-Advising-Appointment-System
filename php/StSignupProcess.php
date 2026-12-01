<?php
require 'db.php';

if (isset($_POST['name'])) {

    $name = $_POST['name'];
    $id = $_POST['ID'];
    $email = $_POST['email'];
    $phone = $_POST['number'];
    $password = $_POST['Password'];

    if (empty($name) || empty($id) || empty($email) || empty($phone) || empty($password)) {
        echo "Please fill in all required fields";
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO Students (student_id, full_name, email, phone, password) 
            VALUES ('$id', '$name', '$email', '$phone', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../StudentPage.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>