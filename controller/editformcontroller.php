<?php
require_once("../model/addeditpromodel.php");
$modelObj = new userModel();
$errors_and_values = $modelObj -> validateform($_POST["productname"], $_POST["textarea"], $_POST["category"], $_POST["price"], $_POST["stockquan"], $_POST["brand"], $_POST["warranty"]);
extract($errors_and_values['errors']);
extract($errors_and_values['values']);

if($nameErr === "" && $areaErr === "" && $categoryErr === "" && $priceErr === "" && $stockErr === "" && $brandErr === "" && $warrantyErr === ""){
    header("Location: ../view/users/Salesman/edit.php");
    //add the product in db
}else{
    header("Location: ../view/users/Salesman/edit.php?nameErr=$nameErr&areaErr=$areaErr&categoryErr=$categoryErr&priceErr=$priceErr&stockErr=$stockErr&brandErr=$brandErr&warrantyErr=$warrantyErr&nameValue=$nameValue&areaValue=$areaValue&categoryValue=$categoryValue&priceValue=$priceValue&stockValue=$stockValue&brandValue=$brandValue&warrantyValue=$warrantyValue");
}
?>