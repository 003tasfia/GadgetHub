<?php
session_start();
session_unset();
session_destroy();

header("Location: ../view/users/login.php");
exit();
?>