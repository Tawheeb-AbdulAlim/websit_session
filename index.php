

<?php
session_start();

if(isset($_SESSION["password"])){
echo "welcome $_SESSION[username]";

echo "<pre><a href='logup.php'> log up<a>"."             "." <a href='logout.php'> log out<a> </pre>";
}
else
    header("location:login.php");
