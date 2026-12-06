<?php 
require_once("../model/usersalesmanageprofilemodel.php");
$modelObj=new userModel();
$errors_and_values=$modelObj -> validateform($_POST["fname"], $_POST["email"], $_POST["phone"]);
extract($errors_and_values['errors']);
extract($errors_and_values['values']);

if($nameErr === "" && $emailErr === "" && $phoneErr === ""){
    //edits data in db 
    header("Location: ../view/users/Salesman/manageprofile.php");
}else{
    header("Location: ../view/users/Salesman/manageprofile.php?nameErr=$nameErr&emailErr=$emailErr&phoneErr=$phoneErr&nameValue=$nameValue&emailValue=$emailValue&phoneValue=$phoneValue");
}
?>