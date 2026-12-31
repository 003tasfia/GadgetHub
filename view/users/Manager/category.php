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
    <title>Category</title>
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
                <h3 id="pagename">Category</h3>
                <p id="pageintro">Here's what's in the inventory</p>
            </div>
            <div id="signoutdiv">
                <a id="signout" href="../../index.php">Sign out</a>
            </div>
        </header>

         <section id="main">
            <section id = "whitecard">
            <section id="secondmain">
            <section id="secondsec">
            <div id="proinven">
                <h3>Category</h3>
            </div>
            <div>
                <a id="addpro" href="addcategory.php">Add Category</a>
            </div>
            </section>

            <div id="table">
                <table id="inventorytable">
                    <tr class="inventorytr">
                        <th class="inventoryth">CATEGORY NAME</th>
                        <th class="inventoryth">ACTION</th>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>Smartphone</b></td>
                        <td class="inventorytd"><a href="editcategory.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>Laptop</b></td>
                        <td class="inventorytd"><a href="editcategory.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>Wearables</b></td>
                        <td class="inventorytd"><a href="editcategory.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>Audio</b></td>
                        <td class="inventorytd"><a href="editcategory.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>Gaming</b></td>
                        <td class="inventorytd"><a href="editcategory.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                </table>
            </div>
            </section>
        </section>
        </section>
    </section>
</body>
</html>