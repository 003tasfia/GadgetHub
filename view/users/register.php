<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['role'] === 'customer') {
        header("Location: ./Customer/customerdashboard.php");
        exit();
    } else if ($_SESSION['role'] === 'manager') {
        header("Location: ./Manager/managerdash.php");
        exit();
    } else if ($_SESSION['role'] === 'admin') {
        header("Location: ./Admin/admin-dashboard.php");
        exit();
    }
}

$name_value = $_SESSION['name_value'] ?? '';
$email_value = $_SESSION['email_value'] ?? '';
$phone_value = $_SESSION['phone_value'] ?? '';
$name_error = $_SESSION['name_error'] ?? '';
$email_error = $_SESSION['email_error'] ?? '';
$phone_error = $_SESSION['phone_error'] ?? '';
$password_error = $_SESSION['password_error'] ?? '';
$confirm_password_error = $_SESSION['confirm_password_error'] ?? '';
$registration_error = $_SESSION['registration_error'] ?? '';
unset($_SESSION['name_value'], $_SESSION['email_value'], $_SESSION['phone_value'], $_SESSION['name_error'], $_SESSION['email_error'], $_SESSION['phone_error'], $_SESSION['password_error'], $_SESSION['confirm_password_error'], $_SESSION['registration_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../assets/managerstyle.css">
    <link rel="icon" href="../favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="../assets/managerscript.js"></script>
</head>
<body id="loginbody">
    <section id="loginleft">
         <div id="logoname">
            <img id="img" src="../images/favicon-32x32.png" alt="logo">
            <h3 id="loginname">GadgetHub</h3>
        </div>
        <div>
            <h1 id="fav">Your next favorite<br>
            <span id="bluespan">gadget is waiting.</span></h1>
            <p id="explorelogin">Explore trusted tech essentials with a shopping<br>experienced designed around you.</p>
        </div>
        <div>
            <div id="emptydiv"></div>
            <p id="loginfootp1">TECH THAT MOVES YOU</p>
            <p id="loginfootp2">Everyday essentials</p>
        </div>
    </section>

    <section id="loginright">
        <div id="whitecardmanage">
            <h2 id="cardtitlelogin">Create your account</h2>
            <p id="cardtitleloginp">Join GadgetHub for smarter shopping</p>

            <p id="cardtitleloginp"><?php echo htmlspecialchars($_GET['message'] ?? ''); ?></p>
            <span style="color:red; font-weight:bold;"><?php echo $registration_error ?></span>

            <form onsubmit="return formValidateRegister()" action="../../controller/registerformcontroller.php" method="post">
                <label class="emailpasslogin" for="fname">Full name</label>
                <input class="textpasslogin" type="text" id="fname" name="name" value="<?php echo htmlspecialchars($name_value) ?>" placeholder="Enter your name" required>
                <span id="fnamespan" style="color:red; font-weight:bold;"><?php echo $name_error ?></span> 
                <br>
                <label class="emailpasslogin" for="email">Email Address</label>
                <input class="textpasslogin" type="email" id="email" name="email" value="<?php echo htmlspecialchars($email_value) ?>" placeholder="Enter your Email" required>
                <span id="emailspan" style="color:red; font-weight:bold;"><?php echo $email_error ?></span>
                <br>
                <label class="emailpasslogin" for="phone">Phone Number</label>
                <input class="textpasslogin" type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone_value) ?>" placeholder="Enter your phone number" required> 
                <span id="phonespan" style="color:red; font-weight:bold;"><?php echo $phone_error ?></span>
                <br>
                <label class="emailpasslogin" for="password">Password</label>
                <input class="textpasslogin" type="password" id="password" name="password" placeholder="Enter your password" required>
                <span id="strongpassspan" style="color:red; font-weight:bold;"><?php echo $password_error ?></span>
                <br>
                <label class="emailpasslogin" for="confirmpass">Confirm Password</label>
                <input class="textpasslogin" type="password" id="confirmpass" name="confirmpass" placeholder="Confirm password" required>
                <span id="passspan" style="color:red; font-weight:bold;"><?php echo $confirm_password_error ?></span>
                <br>
                <input id="loginsubmit" type="submit" value="Create account">
            </form>
            <p id="newto">Already have an account?<br>
            <a id="createaccount" href="login.php">Sign in</a>
            </p>
        </div>
    </section>
</body>
</html>