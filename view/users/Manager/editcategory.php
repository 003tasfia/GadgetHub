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
    <link rel="stylesheet" href="../../assets/managerstyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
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
        <div id="category"><a id="select" class="navs" href="category.php">Category</a></div>
        <div id="manage"><a class="navs" href="manageprofile.php">Manage Profile</a></div>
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
                <h3 id="pagename">Add Category</h3>
                <p id="pageintro">Here's what there will be new in the category</p>
            </div>
            <div id="signoutdiv">
                <a id="signout" href="../../index.php">Sign out</a>
            </div>
        </header>

        <section id="main">
            <section id="whitecard">
                <div>
                <h3 id="cardtitle">Add Category</h3>
                </div>

                <div>
                    <form onsubmit="return formValidateCategory()" action="../../../controller/editcategorycontroller.php" id="addform" method="post">
                        <div id="namedes">
                        <label class="addlabel" for="categoryname">Category Name</label>
                        <input class="addtext" type="text" id="categoryname" name="category" value="<?php echo $_GET["categoryValue"] ?? '' ?>" required>
                        <span id="categorynamespan" style="color:red; font-weight:bold;"><?php echo $_GET["categoryErr"] ?? '' ?></span>
                        </div>

                        <div id="addsubmit">
                            <input id="addsubmitbutton" type="submit" value="Edit Category">
                        </div>
                    </form>
                </div>
            </section>
        </section>
    </section>
    
</body>
</html>