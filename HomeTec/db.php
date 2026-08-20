<?php
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'hometeqdb';

// Create a DB connection
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

// If the DB connection fails, display an error message and exit
if (!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}

// Select the database
mysqli_select_db($conn, $dbname);
?>