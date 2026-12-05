<?php

require_once("../model/userregistermodel.php");
$userModelObj=new UserModel();
$errors_and_values=$userModelObj->validateRegisterForm($_POST["name"], $_POST["email"], $_POST["phone"], $_POST["password"], $_POST["confirmpass"]);
extract($errors_and_values['values']);
extract($errors_and_values['errors']);

if($nameErr === "" && $emailErr === "" && $phoneErr === "" && $passwordErr === "" && $confirmpassErr === ""){
    header("Location: ../view/users/login.php");
    //add info in db
}else{
    header("Location: ../view/users/register.php?nameErr=$nameErr&emailErr=$emailErr&phoneErr=$phoneErr&passwordErr=$passwordErr&confirmpassErr=$confirmpassErr&nameValue=$nameValue&emailValue=$emailValue&phoneValue=$phoneValue&passwordValue=$passwordValue&confirmpassValue=$confirmpassValue");
}
?>
