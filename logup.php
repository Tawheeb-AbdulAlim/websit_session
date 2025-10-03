


<?php
session_start();
 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username=$_POST["username"];
    $password=$_POST["password"];

     $jsonarr=file_get_contents("json.json");
     $arruser=json_decode($jsonarr,true);
     if(!isset($arruser[$username])){
       $arruser[$username]=$password;
    $jsonarr= json_encode($arruser);
    file_put_contents("json.json",$jsonarr);
    $_SESSION["username"]=$username;
    $_SESSION["password"]=$password;
    header("location:index.php");}
     
else
    echo "the user $username already found";

}
?>


<form hi action="logup.php" method="post">
    <fieldset><legend >log up</legend>
    <label for="username">enterusername</label>
    <input type="text"  id="username" name="username" value=<?php echo isset($_POST["username"])?$_POST["username"]:"";?>  >
<br>
<label for="password">enter password</label>
<input type="text" id="password" name="password" value=<?php echo isset($_POST['password'])?$_POST['password']:'' ?> >
<br>
<a href="login.php">login</a>
 <center><input  type="submit" value="send"></center>


</fieldset>
   

    
</form>