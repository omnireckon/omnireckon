<?php

include "config.php";

$name=$_POST['name'];

$email=$_POST['email'];

$message=$_POST['message'];

$sql=$conn->prepare(

"INSERT INTO contact_messages
(name,email,message)

VALUES(?,?,?)"

);

$sql->bind_param(

"sss",

$name,

$email,

$message

);

if($sql->execute()){

header(
"Location: dashboard.php?msg=sent#contact"
);

}else{

header(
"Location: dashboard.php?msg=error#contact"
);

}

?>