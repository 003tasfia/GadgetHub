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
    <title>Add Product</title>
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
        <div id="inventory"><a id="select" class="navs" href="inventory.php">Inventory</a></div>
        <div id="order"><a class="navs" href="order.php">Customer Order</a></div>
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
                <h3 id="pagename">Add Product</h3>
                <p id="pageintro">Here's what there will be new in the inventory</p>
            </div>
            <div id="signoutdiv">
                <a id="signout" href="../../index.php">Sign out</a>
            </div>
        </header>

        <section id="'main">
            <section id="whitecard">
                <div>
                <h3 id="cardtitle">Product Information</h3>
                </div>

                <div>
                    <form onsubmit="return formValidateAdd()" action="../../../controller/addformcontroller.php" id="addform" method="post">
                        <div id="namedes">
                        <label class="addlabel" for="productname">Products Name</label>
                        <input class="addtext" type="text" id="productname" name="productname" value="<?php echo $_GET['nameValue'] ?? '' ?>" required>
                        <span id="productnamespan" style="color:red; font-weight:bold;"><?php echo $_GET['nameErr'] ?? '' ?></span>
                        <label class="addlabel" for="description">Description</label>
                        <input type="text" id="addtextarea" name="textarea" class="addtext" value="<?php echo $_GET['areaValue'] ?? '' ?>" required>
                        <span id="textareaspan" style="color:red; font-weight:bold;"><?php echo $_GET['areaErr'] ?? '' ?></span>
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
                        <span id="categoryspan" style="color:red; font-weight:bold;"><?php echo $_GET['categoryErr'] ?? '' ?></span>
                        <label class="addlabel" for="price">Selling Price (BDT)</label>
                        <input class="addtext" type="number" id="price" name="price" value="<?php echo $_GET['priceValue'] ?? '' ?>" required>
                        <span id="pricespan" style="color:red; font-weight:bold;"><?php echo $_GET['priceErr'] ?? '' ?></span>
                        <label class="addlabel" for="stockquan">Stock Quantity</label>
                        <input class="addtext" type="number" id="stockquan" name="stockquan" value="<?php echo $_GET['stockValue'] ?? '' ?>" required>
                        <span id="quantityspan" style="color:red; font-weight:bold;"><?php echo $_GET['stockErr'] ?? '' ?></span>
                        </div>

                        <div>
                            <label class="addlabel" for="brand">Brand</label>
                            <input class="addtext" type="text" id="brand" name="brand" value="<?php echo $_GET['brandValue'] ?? '' ?>" required>
                            <span id="brandspan" style="color:red; font-weight:bold;"><?php echo $_GET['brandErr'] ?? '' ?></span>
                            <label class="addlabel" for="warranty">Warranty(Months)</label>
                            <input class="addtext" type="number" id="warranty" name="warranty" value="<?php echo $_GET['warrantyValue'] ?? '' ?>" required>
                            <span id="warrantyspan" style="color:red; font-weight:bold;"><?php echo $_GET['warrantyErr'] ?? '' ?></span>
                        </div>

                            <label class="addlabel" for="productimg">Product Image</label>
                            <label id="addupload-box" for="image">
                                 <span id="adduploadspan">+</span>
                                 <span>
                                     <div id="upload-title">Upload product image</div>
                                     <div id="upload-note">PNG or JPG.</div>
                                 </span>
                            </label>
                            <input type="file" id="image" accept="image/png, image/jpeg" hidden required>

                        <div id="addsubmit">
                            <input id="addsubmitbutton" type="submit" value="Add Product">
                        </div>
                    </form>
                </div>
            </section>
        </section>
    </section>    

</body>
</html>