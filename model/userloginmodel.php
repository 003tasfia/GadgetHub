<?php
class userModel{
    function loginformvalidation($email, $password){
        $emailErr = $passwordErr = "";

        $email = trim($email);
        $password = trim($password);
        
        if($email === ""){
            $emailErr = "Email is required";
        }else{
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $emailErr = "Enter a valid email";
            }
        }

        if($password === ""){
            $passwordErr = "Password is required";
        }

        $emailValue = $email;
        $passwordValue = $password;

        return [
            'errors' => ["emailErr" => $emailErr, "passwordErr" => $passwordErr],
            'values' => ["emailValue" => $emailValue, "passwordValue" => $passwordValue]
        ];
    }
}
?>