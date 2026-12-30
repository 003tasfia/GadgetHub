<?php
require_once("../model/editcategorymodel.php");
$modelObj = new userModel();
$errors_and_values = $modelObj -> validateForm($_POST["category"]);
extract($errors_and_values['errors']);
extract($errors_and_values['values']);

if($categoryErr === ""){
    //edit in db
    header("Location: ../view/users/Manager/editcategory.php");
}else{
    header("Location: ../view/users/Manager/editcategory.php?categoryErr=$categoryErr&categoryValue=$categoryValue");
}
?>