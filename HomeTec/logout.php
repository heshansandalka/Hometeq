<?php
session_start();
$pagename = "logout";
include("headfile.html");
include("detectlogin.php");
?>

<h4><?php echo $pagename; ?></h4>

<?php
echo "<p> Thank you, ".$_SESSION['fname']." ".$_SESSION['sname']."</p>";
unset($_SESSION);
session_destroy();
echo "<br><p>You are now logged out</p>";
?>

<?php include("footerfile.html"); ?>