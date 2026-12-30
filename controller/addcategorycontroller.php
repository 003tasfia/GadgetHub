<?php
require_once("../model/addcategorymodel.php");
$modelObj = new userModel();
$errors_and_values = $modelObj -> validateForm($_POST["category"]);
extract($errors_and_values['errors']);
extract($errors_and_values['values']);

if($categoryErr === ""){
    //add in db
    header("Location: ../view/users/Manager/addcategory.php");
}else{
    header("Location: ../view/users/Manager/addcategory.php?categoryErr=$categoryErr&categoryValue=$categoryValue");
}
?>