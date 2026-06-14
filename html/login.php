<?php
session_start();
include "config.php";

$email = trim($_POST['email']);
$password = $_POST['password'];

$sql = $conn->prepare("SELECT * FROM users WHERE email=?");
$sql->bind_param("s", $email);
$sql->execute();

$result = $sql->get_result();

if($result->num_rows == 1){

    $user = $result->fetch_assoc();

    if(password_verify($password, $user['password'])){

        $_SESSION['user'] = $user['fullname'];

        header("Location: dashboard.php?msg=login_success");
        exit();

    } else {

        header("Location: login.html?msg=wrong_password");
        exit();

    }

} else {

    header("Location: login.html?msg=email_not_found");
    exit();

}
?>