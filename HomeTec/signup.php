<?php
// Create and populate a variable called $pagename
$pagename = "sign up"; 

// Call in stylesheet and display name of the page as window title
echo "<link rel='stylesheet' type='text/css' href='./style/mystylesheet.css'>";
echo "<title>" . $pagename . "</title>"; 

echo "<body>";

include("pages/headfile.html"); // include header layout file

// display name of the page on the web page
echo "<h4>" . $pagename . "</h4>"; 

// Task 02: Registration form to allow the user to enter their personal details
echo "<form action='signup_process.php' method='post'>";
echo "<table id='signuptable'>";

echo "<tr><td>First Name:</td><td><input type='text' name='t_fname'></td></tr>";
echo "<tr><td>Last Name:</td><td><input type='text' name='t_sname'></td></tr>";
echo "<tr><td>Address:</td><td><input type='text' name='t_address'></td></tr>";
echo "<tr><td>Postcode:</td><td><input type='text' name='t_postcode'></td></tr>";
echo "<tr><td>Tel No:</td><td><input type='text' name='t_telno'></td></tr>";
echo "<tr><td>Email Address:</td><td><input type='text' name='t_email'></td></tr>";
echo "<tr><td>Password:</td><td><input type='password' name='t_password'></td></tr>";
echo "<tr><td>Confirm password:</td><td><input type='password' name='t_password2'></td></tr>";

echo "<tr><td><input type='submit' value='Sign Up' id='submitbtn'></td>";
echo "<td><input type='reset' value='Clear Form' id='resetbtn'></td></tr>";

echo "</table>";
echo "</form>";

include("pages/footfile.html"); // include footer layout file
echo "</body>";
?>