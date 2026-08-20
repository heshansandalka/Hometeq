<?php
session_start();
include("db.php");
$pagename = "your login results";
include("pages/headfile.html");
?>

<h4><?php echo $pagename; ?></h4>

<?php
echo "<link rel=stylesheet type=text/css href=style/mystylesheet.css>";
$email = $_POST['l_email'];
$password = $_POST['l_password'];

if (empty($email) or empty($password))
{
    echo "<p><b>Login failed!</b>";
    echo "<br>login form incomplete";
    echo "<br>Make sure you provide all the required details</p>";
    echo "<br><p> Go back to <a href=login.php>login</a></p>";
}
else
{
    $SQL = "SELECT * FROM Users WHERE userEmail = '".$email."'";
    $exeSQL = mysqli_query($conn, $SQL) or die (mysqli_error($conn));
    $nbrecs = mysqli_num_rows($exeSQL);

    if ($nbrecs == 0)
    {
        echo "<p><b>Login failed!</b>";
        echo "<br>Email not recognised</p>";
        echo "<br><p> Go back to <a href=login.php>login</a></p>";
    }
    else
    {
        $arrayuser = mysqli_fetch_array($exeSQL);

        if ($arrayuser['userPassword'] <> $password)
        {
            echo "<p><b>Login failed!</b>";
            echo "<br>Password not valid</p>";
            echo "<br><p> Go back to <a href=login.php>login</a></p>";
        }
        else
        {
            echo "<p><b>Login success</b></p>";
            $_SESSION['userid'] = $arrayuser['userId'];
            $_SESSION['fname'] = $arrayuser['userFName'];
            $_SESSION['sname'] = $arrayuser['userSName'];
            $_SESSION['usertype'] = $arrayuser['userType'];

            echo "<p>Welcome, ". $_SESSION['fname']." ".$_SESSION['sname']."</p>";

            if ($_SESSION['usertype']=='C')
            {
                echo "<p>User Type: homteq Customer</p>";
            }
            if ($_SESSION['usertype']=='A')
            {
                echo "<p>User type: homteq Administrator</p>";
            }

            echo "<br><p>Continue shopping for <a href=index.php>Home Tech</a>";
            echo "<br>View your <a href=basket.php>Smart Basket</a></p>";
        }
    }
}
?>

<?php include("pages/footfile.html"); ?>