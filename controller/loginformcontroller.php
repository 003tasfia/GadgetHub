<?php
require_once("../model/userloginmodel.php");
$userModelObj = new userModel();
$error_and_values = $userModelObj -> loginformvalidation($_POST["email"], $_POST["password"]);
extract($error_and_values['values']);
extract($error_and_values['errors']);

if($emailErr === "" && $passwordErr === ""){
    //redirects according to their roles dashboards
}else{
    header("Location: ../view/users/login.php?emailErr=$emailErr&passwordErr=$passwordErr&emailValue=$emailValue&passwordValue=$passwordValue");
}
?>