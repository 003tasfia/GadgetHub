<?php
session_start();
require_once("../model/userloginmodel.php");
$userModelObj = new userModel();
$error_and_values = $userModelObj -> loginformvalidation($_POST["email"], $_POST["password"]);
extract($error_and_values['values']);
extract($error_and_values['errors']);

if($emailErr === "" && $passwordErr === ""){
    $role = $userModelObj -> logindatabase( $_POST["email"], $_POST["password"]);
    if($role !== ""){
        session_regenerate_id(true);
        $role = $user['role'];
        $_SESSION['logged_in'] = true;
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $emailValue;
        $_SESSION['last_login'] = date("d-M-Y H:i:s", time());
        $_SESSION['role'] = $role;

        if($role === "customer"){
            header("Location: ../view/users/Customer/customerdashboard.html");
        }else if($role === "manager"){
            header("Location: ../view/users/Manager/managerdash.php");
        }else if($role === "admin"){
            header("Location: ../view/users/Admin/admin-dashboard.html");
        }
        exit();
    }else{
        $_SESSION['login_error'] = "Invalid email or password";
        $_SESSION['email_value'] = $emailValue;
        header("Location: ../view/users/login.php");
        exit();
    }
}else{
    $_SESSION['email_error'] = $emailErr;
    $_SESSION['password_error'] = $passwordErr;
    $_SESSION['email_value'] = $emailValue;
    header("Location: ../view/users/login.php");
    exit();
}
?>