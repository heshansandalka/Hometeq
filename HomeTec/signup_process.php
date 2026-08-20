<?php
session_start();
include("db.php");
mysqli_report(MYSQLI_REPORT_OFF); // Task 04: deactivate automatic error messaging so we can handle errors manually

// Create and populate a variable called $pagename
$pagename = "sign up results";

// Call in stylesheet and display name of the page as window title
echo "<link rel='stylesheet' type='text/css' href='./style/mystylesheet.css'>";
echo "<title>" . $pagename . "</title>";

echo "<body>";

include("pages/headfile.html"); // include header layout file

// display name of the page on the web page
echo "<h4>" . $pagename . "</h4>";

// Task 03: Capture the 7 inputs entered in the form using the $_POST superglobal variable
$fname     = $_POST['t_fname'];
$sname     = $_POST['t_sname'];
$address   = $_POST['t_address'];
$postcode  = $_POST['t_postcode'];
$telno     = $_POST['t_telno'];
$email     = $_POST['t_email'];
$password  = $_POST['t_password'];
$password2 = $_POST['t_password2'];

// Task 04: Validate that no mandatory fields have been left empty
if (!empty($fname) && !empty($sname) && !empty($address) && !empty($postcode) && !empty($telno) && !empty($email) && !empty($password) && !empty($password2)) {

    // Check the 2 entered passwords match
    if ($password == $password2) {

        // Define regular expression for a valid email address
        $emailregex = "/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";

        if (preg_match($emailregex, $email)) {

            // Write and execute the SQL query to insert the new user into the Users table
            $SQL = "INSERT INTO Users (userType, userFName, userSName, userAddress, userPostCode, userTelNo, userEmail, userPassword) VALUES ('C', '" . $fname . "', '" . $sname . "', '" . $address . "', '" . $postcode . "', '" . $telno . "', '" . $email . "', '" . $password . "')";
            $exeSQL = mysqli_query($conn, $SQL);

            if ($exeSQL) {
                echo "<p>Sign-Up Complete</p>";
                echo "<p>Go to Log In Page: <a href='login.php'>Log In</a></p>";
            } else {
                echo "<p><b>Your sign-up failed!</b></p>";
                $errno = mysqli_errno($conn);

                if ($errno == 1062) {
                    echo "<p>An account with your e-mail address is already registered.</p>";
                    echo "<p>Go back to: <a href='signup.php'>sign up</a></p>";
                } elseif ($errno == 1064) {
                    echo "<p>Invalid characters used</p>";
                    echo "<p>Go back to: <a href='signup.php'>sign up</a></p>";
                } else {
                    echo "<p>An unexpected error occurred.</p>";
                    echo "<p>Go back to: <a href='signup.php'>sign up</a></p>";
                }
            }

        } else {
            echo "<p><b>Your sign-up failed!</b></p>";
            echo "<p>Please insert your e-mail address correctly.</p>";
            echo "<p>Go back to: <a href='signup.php'>sign up</a></p>";
        }

    } else {
        echo "<p><b>Your sign-up failed!</b></p>";
        echo "<p>The two passwords are not matching.</p>";
        echo "<p>Go back to: <a href='signup.php'>sign up</a></p>";
    }

} else {
    echo "<p><b>Your sign-up failed!</b></p>";
    echo "<p>All the mandatory fields need to be filled in.</p>";
    echo "<p>Go back to: <a href='signup.php'>sign up</a></p>";
}

include("pages/footfile.html"); // include footer layout file
echo "</body>";
?>