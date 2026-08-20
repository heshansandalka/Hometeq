<?php
session_start();
include("db.php");

$pagename = "smart basket";
echo "<link rel=stylesheet type=text/css href=style/mystylesheet.css>";
echo "<title>" . $pagename . "</title>";
echo "<body>";
include("pages/headfile.html");
echo "<h4>" . $pagename . "</h4>";

// --- Task 08: Remove an item from the basket ---
if (isset($_POST['del_prodid'])) {
    $delprodid = $_POST['del_prodid'];
    unset($_SESSION['basket'][$delprodid]);
    echo "<p>1 item removed</p>";
}

// --- Task 01, 02 & 03: Add item or check if basket is unchanged ---
if (isset($_POST['h_prodid'])) {
    $newprodid = $_POST['h_prodid'];
    $reququantity = $_POST['p_quantity'];

  
    // Store item in session array
    $_SESSION['basket'][$newprodid] = $reququantity;
    echo "<p>1 item added</p>";
} else {
    // Show unchanged message only if remove action wasn't triggered
    if (!isset($_POST['del_prodid'])) {
        echo "<p>Basket unchanged</p>";
    }
}

// --- Task 04: Display content of the basket session ---
$total = 0;

echo "<p><table id='baskettable'>";
echo "<tr>";
echo "<th>Product Name</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Remove</th>";
echo "</tr>";

if (isset($_SESSION['basket']) && !empty($_SESSION['basket'])) {
    foreach ($_SESSION['basket'] as $index => $value) {
        $SQL = "select prodId, prodName, prodPrice from Product where prodId=" . $index;
        $exeSQL = mysqli_query($conn, $SQL) or die(mysqli_error($conn));
        $arrayp = mysqli_fetch_array($exeSQL);

        echo "<tr>";
        echo "<td>" . $arrayp['prodName'] . "</td>";
        echo "<td>&pound;" . number_format($arrayp['prodPrice'], 2) . "</td>";
        echo "<td style='text-align:center;'>" . $value . "</td>";

        $subtotal = $arrayp['prodPrice'] * $value;
        echo "<td>&pound;" . number_format($subtotal, 2) . "</td>";

        // --- Task 08: Remove form button ---
        echo "<td>";
        echo "<form action='basket.php' method='post'>";
        echo "<input type='submit' value='Remove' id='submitbtn'>";
        echo "<input type='hidden' name='del_prodid' value='" . $arrayp['prodId'] . "'>";
        echo "</form>";
        echo "</td>";

        echo "</tr>";

        $total = $total + $subtotal;
    }
} else {
    echo "<tr><td colspan='5'>Empty basket</td></tr>";
}

// Display Total
echo "<tr>";
echo "<td colspan=3><b>TOTAL</b></td>";
echo "<td colspan=2><b>&pound;" . number_format($total, 2) . "</b></td>";
echo "</tr>";
echo "</table>";

// --- Task 06: Clear basket link ---
echo "<br><p><a href='clearbasket.php'>CLEAR BASKET</a></p>";

// --- Task 07: Signup & Login links ---
echo "<p>New homteq customers: <a href='signup.php'>Sign up</a></p>";
echo "<p>Returning homteq customers: <a href='login.php'>Login</a></p>";

include("pages/footfile.html");
echo "</body>";
?>