<?php
require_once("../model/userloginmodel.php");
$userModelObj = new userModel();
$error_and_values = $userModelObj -> loginformvalidation($_POST["email"], $_POST["password"]);
extract($error_and_values['values']);
extract($error_and_values['errors']);

if($emailErr === "" && $passwordErr === ""){
    $roles = $userModelObj -> logindatabase( $_POST["email"], $_POST["password"]);
    if($roles === "customer"){
        header("Location: ../view/users/Customer/customerdashboard.html");
    } else if($roles === "manager"){
        header("Location: ../view/users/Manager/managerdash.php");
    }else if($roles === "admin"){
        header("Location: ../view/users/Admin/admin-dashboard.html");
    }
}else{
    header("Location: ../view/users/login.php?emailErr=$emailErr&passwordErr=$passwordErr&emailValue=$emailValue&passwordValue=$passwordValue");
}
?>