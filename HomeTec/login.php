<?php
session_start();
$pagename = "login";
include("pages/headfile.html");
?>

<h4><?php echo $pagename; ?></h4>

<?php
echo "<link rel=stylesheet type=text/css href=style/mystylesheet.css>";
echo "<form action=login_process.php method=post>";
echo "<table id='baskettable'>";

echo "<tr>";
echo "<td>Email</td>";
echo "<td><input type=text name=l_email size=40></td>";
echo "</tr>";

echo "<tr>";
echo "<td>Password</td>";
echo "<td><input type=password name=l_password size=40></td>";
echo "</tr>";

echo "<tr>";
echo "<td><input type=submit value='Login' id='submitbtn'></td>";
echo "<td><input type=reset value='Clear Form' id='submitbtn'></td>";
echo "</tr>";

echo "</table>";
echo "</form>";
?>

<?php include("pages/footfile.html"); ?>