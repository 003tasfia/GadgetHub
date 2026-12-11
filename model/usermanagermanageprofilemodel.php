<?php
class userModel{
    function validateform($name, $email, $phone){
        $nameErr = $emailErr = $phoneErr = "";

        $name = trim($name);
        $email = trim($email);
        $phone = trim($phone);

        if($name === ""){
            $nameErr = "Name is required";
        }else{
            if(strlen($name)<5 || strlen($name)>50){
                $nameErr = "Name must be atleast 5 and maximum 50 characters";
            }else if(!preg_match("/^[a-zA-Z' -]*$/", $name)){
                $nameErr = "Name should contain letters, spaces, hyphens and apostrophes";
            }
        }

        if($email === ""){
            $emailErr = "Email is Required";
        }else{
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $emailErr = "Enter a valid email address";
            }
        }

        if($phone === ""){
            $phoneErr = "Phone number is required";
        }else{
            if(!preg_match("/^01[3-9][0-9]{8}$/", $phone)){
                $phoneErr = "Enter a valid phone number";
            }
        }

        $nameValue = $name;
        $emailValue = $email;
        $phoneValue = $phone;

        return [
            'errors' => ["nameErr" => $nameErr, "emailErr" => $emailErr, "phoneErr" => $phoneErr],
            'values' => ["nameValue" => $nameValue, "emailValue" => $emailValue, "phoneValue" => $phoneValue]
        ];
    }
}
?>