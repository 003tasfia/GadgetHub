<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../assets/salesmanstyle.css">
    <link rel="icon" href="../favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="../assets/salesmanscript.js"></script>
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

            <form onsubmit="return formValidateRegister()" action="../../controller/registerformcontroller.php" method="post">
                <label class="emailpasslogin" for="fname">Full name</label>
                <input class="textpasslogin" type="text" id="fname" name="name" value="<?php echo $_GET['nameValue'] ?? '' ?>" placeholder="Enter your name" required>
                <span id="fnamespan" style="color:red; font-weight:bold;"><?php echo $_GET['nameErr'] ?? '' ?></span> 
                <br>
                <label class="emailpasslogin" for="email">Email Address</label>
                <input class="textpasslogin" type="email" id="email" name="email" value="<?php echo $_GET['emailValue'] ?? '' ?>" placeholder="Enter your Email" required>
                <span id="emailspan" style="color:red; font-weight:bold;"><?php echo $_GET['emailErr'] ?? '' ?></span>
                <br>
                <label class="emailpasslogin" for="phone">Phone Number</label>
                <input class="textpasslogin" type="text" id="phone" name="phone" value="<?php echo $_GET['phoneValue'] ?? '' ?>" placeholder="Enter your phone number" required> 
                <span id="phonespan" style="color:red; font-weight:bold;"><?php echo $_GET['phoneErr'] ?? '' ?></span>
                <br>
                <label class="emailpasslogin" for="password">Password</label>
                <input class="textpasslogin" type="password" id="password" name="password" value="<?php echo $_GET['passwordValue'] ?? '' ?>" placeholder="Enter your password" required>
                <span id="strongpassspan" style="color:red; font-weight:bold;"><?php echo $_GET['passwordErr'] ?? '' ?></span>
                <br>
                <label class="emailpasslogin" for="confirmpass">Confirm Password</label>
                <input class="textpasslogin" type="password" id="confirmpass" name="confirmpass" value="<?php echo $_GET['confirmpassValue'] ?? '' ?>" placeholder="Confirm password" required>
                <span id="passspan" style="color:red; font-weight:bold;"><?php echo $_GET['confirmpassErr'] ?? '' ?></span>
                <br>
                <input id="loginsubmit" type="submit" value="Create account">
            </form>
            <p id="newto">Already have an account?<br>
            <a id="createaccount" href="login.html">Sign in</a>
            </p>
        </div>
    </section>
</body>
</html>