<?php
session_start();
if(($_SESSION["role"] ?? "") !== "manager"){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="../../favicon.ico">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../assets/managerstyle.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profile</title>
    <script src="../../assets/managerscript.js"></script>
</head>
<body id="salesbody">
    <section id="left">
    <header id="leftheader">
        <div id="leftheaderchild">
            <div id="imgdiv"><img id=img src="../../images/favicon-32x32.png" alt="logo"></div>
            <div id="inline">
                <h3 class="webname">GadgetHub</h3>
                <p class="webname" id="smart">SMARTER SHOPPING</p>
            </div>
        </div>
    </header>
    <div>
        <p id="role">Manager</p>
    </div>

    <div id="navi">
    <nav>
        <div id="dash"><a class="navs" href="managerdash.php">Overview</a></div>
        <div id="inventory"><a class="navs" href="inventory.php">Inventory</a></div>
        <div id="order"><a class="navs" href="order.php">Customer Order</a></div>
        <div id="category"><a class="navs" href="category.php">Category</a></div>
        <div id="manage"><a id="select" class="navs" href="manageprofile.php">Manage Profile</a></div>
    </nav>
    </div>

    <footer id="leftfooter">
        <div id="proimgdiv"><img id="proimg" src="" alt="profilepicture"></div>
        <div id="identity">
            <h5 class="footele"><?php echo htmlspecialchars($_SESSION["name"]); ?></h5>
            <p class="footele">Manager</p>
        </div>
    </footer>
    </section>

    <section id="right">
        <header id="rightheader">
            <div>
                <h3 id="pagename">Manage Profile</h3>
                <p id="pageintro">Keep your details up-to-date</p>
            </div>
            <div id="signoutdiv">
                <a id="signout" href="../../index.php">Sign out</a>
            </div>
        </header>

        <section id="'main">
            <section id="whitecardmanage">
                <h4 id="cardtitle">Personal Information</h4>
                <form onsubmit="return formValidateManage()" action="../../../controller/managermanageprofileformcontroller.php" id="addform" method="post">
                    <div id="namedes">
                        <label class="addlabel" for="fname">Full Name</label>
                        <input class="addtext" type="text" id="fname" name="fname" value="<?php echo $_GET['nameValue'] ?? '' ?>" required>
                        <span id="fnamespan" style="color:red; font-weight:bold;"><?php echo $_GET['nameErr'] ?? '' ?></span>
                    <div>
                        <label class="addlabel" for="email">Email</label>
                        <input class="addtext" type="email" id="email" name="email" value="<?php echo $_GET['emailValue'] ?? '' ?>" required>
                        <span id="emailspan" style="color:red; font-weight:bold;"><?php echo $_GET['emailErr'] ?? '' ?></span>
                    </div>

                    <div>
                        <label class="addlabel" for="phoneno">Phone Number</label>
                        <input class="addtext" type="text" id="phoneno" name="phone" value="<?php echo $_GET['phoneValue'] ?? '' ?>" required>
                        <span id="phonespan" style="color:red; font-weight:bold;"><?php echo $_GET['phoneErr'] ?? '' ?></span>
                    </div>
                    </div>
                    
                    <label class="addlabel" for="productimg">Profile Picture</label>
                    <label id="addupload-box" class="upload-box" for="image">
                        <span id="adduploadspan">+</span>
                        <span>
                            <div class="upload-title">Upload product image</div>
                            <div class="upload-note">PNG or JPG.</div>
                        </span>
                    </label>
                    <input type="file" id="image" accept="image/png, image/jpeg" hidden>

                    <div id="addsubmit">
                        <input id="addsubmitbutton" type="submit" value="Save Changes">
                    </div>
                </form>
            </section>
        </section>
    </section>
    </div>
</body>
</html>