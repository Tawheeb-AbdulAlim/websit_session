<?php

session_start();
session_unset();
session_destroy();

echo "you loged out";
 //echo"loged out <br>";
 //echo"<a href='login.php'> log in<a>";
 header("refresh:5; url=login.php"); 

