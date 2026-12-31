<?php
require_once("../db/DBconn.php");
class UserModel{

    private $conn;

    public function __construct(){
        $db = new DBconn();
        $this->conn = $db->connect();
    }

    function cleanInput($value){
        $value = trim($value);
        return $value;
    }

    function validateRegisterForm($name, $email, $phone, $password, $confirmpass){
        $nameErr = $emailErr = $phoneErr = $passwordErr = $confirmpassErr = "";

        $name = $this->cleanInput($name);
        $email = $this->cleanInput($email);
        $phone = $this->cleanInput($phone);
        $password = $this->cleanInput($password);
        $confirmpass = $this->cleanInput($confirmpass);

        if($name === ""){
            $nameErr = "Name is required";
        }else{
            if(!preg_match("/^[a-zA-Z' -]*$/", $name)){
                $nameErr = "Name should contain letters, spaces, hyphens and apostrophes";
            }else if(strlen($name)<5 || strlen($name)>50){
                $nameErr  = "Name should contain atleast 5 and maximum 50 characters";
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

        if($password === ""){
            $passwordErr = "Password is required";
        }else{
            $pass = $password;
            $smallalphabet = $capalphabet = $number = $special = false;
            for($i = 0; $i < strlen($pass); $i++){
                $c = $pass[$i];

                if($c >= 'a' && $c <= 'z'){
                    $smallalphabet = true;
                }else if($c >= 'A' && $c <= 'Z'){
                    $capalphabet = true;
                }else if($c >= '0' && $c <='9'){
                    $number = true;
                }else if($c == '@' || $c == '#' || $c == '&'){
                    $special = true;
                }
            }

            if(!$smallalphabet || !$capalphabet || !$number || !$special){
                $passwordErr = "Password must contain small and capital letters, numbers and special characters";
            }
        }

        if($confirmpass === ""){
            $confirmpassErr = "Please confirm your password";
        }else{
            if($password !== $confirmpass){
                $confirmpassErr = "Passwords don't match";
            }
        }

        $nameValue = $name;
        $emailValue = $email;
        $phoneValue = $phone;
        $passwordValue = $password;
        $confirmpassValue = $confirmpass;    
        
        return [
            'errors' => ["nameErr" => $nameErr, "emailErr" => $emailErr, "phoneErr" => $phoneErr, "passwordErr" => $passwordErr, "confirmpassErr" => $confirmpassErr],
            'values' => ["nameValue" => $nameValue, "emailValue" => $emailValue, "phoneValue" => $phoneValue, "passwordValue" => $passwordValue, "confirmpassValue" => $confirmpassValue]
        ];
    }

    function registerdatabase($name, $email, $phone, $password){
        $hash_pass = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users(`name`, `email`, `phone`, `password`, `role`) VALUES('$name', '$email', '$phone', '$hash_pass', 'customer');";
        $result = $this->conn->query($sql);
        
        if($result){
            return true;
        }else{
            return false;
        }
    }
}
?>
