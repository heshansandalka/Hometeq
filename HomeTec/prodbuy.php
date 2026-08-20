<?php
// Task 01: Connect to database
include("db.php");

// Create and populate a variable called $pagename
$pagename = "A smart buy for a smart home";

// Call in stylesheet and display name of the page as window title
echo "<link rel=stylesheet type=text/css href=style/mystylesheet.css>";
echo "<title>" . $pagename . "</title>";

echo "<body>";

include("pages/headfile.html"); // include header layout file

// display name of the page on the web page
echo "<h4>" . $pagename . "</h4>";

// Task 01: Retrieve the product id passed from previous page using GET method
$prodid = $_GET['u_prod_id'];

// Display the value of the product id for debugging
echo "<p>Selected product Id: " . $prodid . "</p>";

// Task 02: SQL query to retrieve specific product details based on $prodid
$SQL = "SELECT prodId, prodName, prodPicNameLarge, prodDescripLong, prodPrice, prodQuantity FROM Product WHERE prodId = " . $prodid;
$exeSQL = mysqli_query($conn, $SQL) or die(mysqli_error($conn));

echo "<table style='border: 0px'>";

while ($arrayp = mysqli_fetch_array($exeSQL)) {
    echo "<tr>";
    echo "<td style='border: 0px'>";
    // Display the large image
    echo "<img src='image/" . $arrayp['prodPicNameLarge'] . "' height='300' width='300'>";
    echo "</td>";
    echo "<td style='border: 0px'>";
    echo "<p><h5>" . $arrayp['prodName'] . "</h5></p>";
    echo "<p>" . $arrayp['prodDescripLong'] . "</p>";
    echo "<p><b>&pound;" . $arrayp['prodPrice'] . "</b></p>";
    
    // Display remaining stock quantity
    echo "<p>Left in Stock: " . $arrayp['prodQuantity'] . "</p>";

    // Task 03 & 04: Form to select quantity and add to basket
    echo "<p>Number to be purchased: ";
    echo "<form action='basket.php' method='post' id='qtyForm'>";

    // Replace dropdown with plus/minus controls
    echo "<div class='qty-controls' style='display:flex;align-items:center;margin:6px 0;'>";
    echo "<button type='button' onclick='decreaseQty()' class='qty-btn' style='padding:6px 10px;border-radius:4px;border:1px solid #777;background:#eee;cursor:pointer;'>-</button>";
    echo "<input type='text' id='p_quantity' name='p_quantity' value='1' readonly style='width:40px;text-align:center;margin:0 8px;border:1px solid #ccc;padding:6px;border-radius:4px;'>";
    echo "<button type='button' onclick='increaseQty()' class='qty-btn' style='padding:6px 10px;border-radius:4px;border:1px solid #777;background:#eee;cursor:pointer;'>+</button>";
    echo "</div>";

    // Submit button and hidden product id field
    echo "<input type='submit' name='submitbtn' value='ADD TO BASKET' id='submitbtn'>";
    echo "<input type='hidden' name='h_prodid' value='" . $prodid . "'>";
    echo "</form>";
    echo "</p>";

    // JavaScript to enforce min/max quantity
    echo "<script>\n";
    echo "var maxQty = " . $arrayp['prodQuantity'] . ";\n";
    echo "function increaseQty(){\n";
    echo "  var qty = document.getElementById('p_quantity');\n";
    echo "  var val = parseInt(qty.value) || 1;\n";
    echo "  if(val < maxQty) qty.value = val + 1;\n";
    echo "}\n";
    echo "function decreaseQty(){\n";
    echo "  var qty = document.getElementById('p_quantity');\n";
    echo "  var val = parseInt(qty.value) || 1;\n";
    echo "  if(val > 1) qty.value = val - 1;\n";
    echo "}\n";
    echo "</script>";

    echo "</td>";
    echo "</tr>";
}
echo "</table>";

include("pages/footfile.html"); // include footer layout file
echo "</body>";
?>