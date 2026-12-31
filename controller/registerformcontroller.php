<?php
session_start();
require_once("../model/userregistermodel.php");
$userModelObj=new UserModel();
$errors_and_values=$userModelObj->validateRegisterForm($_POST["name"], $_POST["email"], $_POST["phone"], $_POST["password"], $_POST["confirmpass"]);
extract($errors_and_values['values']);
extract($errors_and_values['errors']);

if($nameErr === "" && $emailErr === "" && $phoneErr === "" && $passwordErr === "" && $confirmpassErr === ""){
    $registrationsuccess = $userModelObj->registerdatabase($_POST["name"], $_POST["email"], $_POST["phone"], $_POST["password"]);
    if($registrationsuccess){
        header("Location: ../view/users/login.php");
    }else{
        $_SESSION['registration_error'] = "Registration failed. Please try again.";
        $_SESSION['name_value'] = $nameValue;
        $_SESSION['email_value'] = $emailValue;
        $_SESSION['phone_value'] = $phoneValue;
        header("Location: ../view/users/register.php?message=Registration failed. Please try again.");
    }
}else{
    $_SESSION['name_error'] = $nameErr;
    $_SESSION['email_error'] = $emailErr;
    $_SESSION['phone_error'] = $phoneErr;
    $_SESSION['password_error'] = $passwordErr;
    $_SESSION['confirm_password_error'] = $confirmpassErr;

    $_SESSION['name_value'] = $nameValue;
    $_SESSION['email_value'] = $emailValue;
    $_SESSION['phone_value'] = $phoneValue;
    header("Location: ../view/users/register.php");
    exit();
}
?>
