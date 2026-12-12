<?php
class userModel{
    function validateForm($category){
        $categoryErr = "";

        $category = trim($category);

        if($category === ""){
            $categoryErr = "Category is required";
        }

        $categoryValue = $category;

        return[
            'values' => ["categoryValue" => $categoryValue],
            'errors' => ["categoryErr" => $categoryErr]
        ];
    }
}
?>