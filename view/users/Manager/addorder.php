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
    <title>Add Customer Order</title>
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
        <div id="order"><a id="select" class="navs" href="order.php">Customer Order</a></div>
        <div id="category"><a class="navs" href="category.php">Category</a></div>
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
                <h3 id="pagename">Customer Orders</h3>
                <p id="pageintro">Here's what you need to know</p>
            </div>
            <div id="signoutdiv">
                <a id="signout" href="../../index.php">Sign out</a>
            </div>
        </header>

        <section id="main">
            <section id="whitecard">
                <div>
                <h3 id="cardtitle">Customer Order</h3>
                </div>

                <div>
                    <form onsubmit="return formValidateAddOrder()" action="" id="addform" method="post">
                        <div id="namedes">
                        <label class="addlabel" for="customername">Customer Name</label>
                        <input class="addtext" type="text" id="customername" name="customername" required>
                        <span id="customernamespan" style="color:red; font-weight:bold;"></span>
                        <label class="addlabel" for="productname">Product Name</label>
                        <input type="text" id="productname" name="productname" class="addtext"  required>
                        <span id="productnamespan" style="color:red; font-weight:bold;"></span>
                        </div>

                        <div>
                        <label class="addlabel" for="category">Category</label>
                        <select class="addtext" id="category" name="category" required>
                            <option value="" selected>Select category</option>
                            <option value="smartphone">Smartphone</option>
                            <option value="laptop">Laptop</option>
                            <option value="wearables">Wearables</option>
                            <option value="audio">Audio</option>
                            <option value="accessories">Accessories</option>
                        </select>
                        <span id="categoryspan" style="color:red; font-weight:bold;"></span>
                        <label class="addlabel" for="stockquan">Quantity</label>
                        <input class="addtext" type="number" id="stockquan" name="stockquan" required>
                        <span id="quantityspan" style="color:red; font-weight:bold;"></span>
                        <label class="addlabel" for="orderstatus">Status</label>
                        <select class="addtext" id="orderstatus" name="orderstatus" required>
                            <option value="" selected>Select status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                        </select>
                        <span id="orderstatusspan" style="color:red; font-weight:bold;"></span>
                        </div>

                        <div>
                            <label class="addlabel" for="brand">Brand</label>
                            <input class="addtext" type="text" id="brand" name="brand" required>
                            <span id="brandspan" style="color:red; font-weight:bold;"></span>
                            <label class="addlabel" for="price">Price (BDT)</label>
                            <input class="addtext" type="number" id="price" name="price" required>
                            <span id="pricespan" style="color:red; font-weight:bold;"></span>
                        </div>

                        <div id="addsubmit">
                            <input id="addsubmitbutton" type="submit" value="Add Order">
                        </div>
                    </form>
                </div>
            </section>
        </section>
    </section>
    
</body>
</html>