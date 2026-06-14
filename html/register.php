<?php
include "config.php";

$fullname = trim($_POST['fullname']);
$email    = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check = $conn->prepare(
"SELECT id FROM users WHERE email=?"
);

$check->bind_param("s",$email);
$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){

header(
"Location: register.html?msg=email_exists"
);
exit();

}

$sql = $conn->prepare(
"INSERT INTO users(fullname,email,password)
VALUES(?,?,?)"
);

$sql->bind_param(
"sss",
$fullname,
$email,
$password
);

if($sql->execute()){

header(
"Location: login.html?msg=registered"
);

}else{

header(
"Location: register.html?msg=error"
);

}
?>