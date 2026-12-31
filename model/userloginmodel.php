<?php
require_once("../db/DBconn.php");
class userModel{
    private $conn;

    public function __construct(){
        $db = new DBconn();
        $this->conn = $db->connect();
    }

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

    function logindatabase($email, $password){
        $sql = "SELECT email, password, role FROM users where email = '$email';";
        $result = $this->conn->query($sql);
        
        if($result->num_rows>0){
            while($row = $result->fetch_assoc()){
                $hash = $row['password'];

                $password_matched = password_verify($password, $hash);
                if($password_matched){
                    return $row['role'];
                }else{
                    return "";
                }
            }
        }else{
            return "";
        }
    }
}
?>