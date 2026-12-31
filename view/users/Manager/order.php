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
    <title>Customer Order</title>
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
            <section id="secondsec">
            <div id="proinven">
                <h3>Customer Orders</h3>
            </div>
            <div>
                <a id="addpro" href="addorder.php">Add Order</a>
            </div>
            </section>

            <section id="stats">
            <div class="statbox" id="product">
                <div class="space"><pre>   </pre></div>
                <div class="info">
                    <p>Processing</p>
                </div>
                <br>
                <div class="info">
                    <h3>8</h3>
                </div>
            </div>

            <div class="statbox" id="product">
                <div class="space"><pre>   </pre></div>
                <div class="info">
                    <p>Pending</p>
                </div>
                <br>
                <div class="info">
                    <h3>86</h3>
                </div>
            </div>

            <div class="statbox" id="instock">
                <div class="space"><pre>   </pre></div>
                <div class="info">
                    <p>Shipped</p>
                </div>
                <br>
                <div class="info">
                    <h3>71</h3>
                </div>
            </div>

            <div class="statbox" id="product">
                <div class="space"><pre>   </pre></div>
                <div class="info">
                    <p>Delivered</p>
                </div>
                <br>
                <div class="info">
                    <h3>86</h3>
                </div>
            </div>
            </section>

            <div id="table">
                <table id="inventorytable">
                    <tr class="inventorytr">
                        <th class="inventoryth">ORDER ID</th>
                        <th class="inventoryth">CUSTOMER</th>
                        <th class="inventoryth">PLACED</th>
                        <th class="inventoryth">ITEMS</th>
                        <th class="inventoryth">TOTAL</th>
                        <th class="inventoryth">STATUS</th>
                        <th class="inventoryth">ACTION</th>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>GH-40841</b></td>
                        <td class="inventorytd">Mr. Rahman</td>
                        <td class="inventorytd">Wednesday, 10.42 AM</td>
                        <td class="inventorytd">4</td>
                        <td class="inventorytd"><div>34,500</div></td>
                        <td class="inventorytd"><div>Pending</div></td>
                        <td class="inventorytd"><a href="editorder.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                    <tr class="inventorytr">
                        <td class="inventorytd"><b>GH-40841</b></td>
                        <td class="inventorytd">Mr. Rahman</td>
                        <td class="inventorytd">Wednesday, 10.42 AM</td>
                        <td class="inventorytd">4</td>
                        <td class="inventorytd"><div>34,500</div></td>
                        <td class="inventorytd"><div>Pending</div></td>
                        <td class="inventorytd"><a href="editorder.php">Edit</a><button class="deletebutton">Delete</button></td>
                    </tr>
                </table>
            </div>

            <div id="showAll">
                <button>Show All</button>
            </div>
        </section>
    </section>

    
</body>
</html>