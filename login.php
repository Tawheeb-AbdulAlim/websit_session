<?php
session_start();

if (isset($_SESSION["password"]))
header("location:index.php");
elseif($_SERVER["REQUEST_METHOD"]=="POST"){
$username= $_POST["username"];
$password= $_POST["password"];
$jsonarr=file_get_contents("json.json");
$arruser=json_decode($jsonarr,true);
if(isset($arruser[$username]) && $arruser[$username]==$password){
 $_SESSION["password"]=$password;
 $_SESSION["username"]=$username;
 header("location:index.php");


}

else{
    echo"rong entered";
}}



?>




<form hi action="login.php" method="post">
    <fieldset><legend >login</legend>
    <label for="username">enterusername</label>
    <input type="text"  id="username" name="username" value=<?php echo isset($_POST["username"])?$_POST["username"]:"";?>  >
<br>
<label for="password">enter password</label>
<input type="text" id="password" name="password" value=<?php echo isset($_POST['password'])?$_POST['password']:'' ?> >
<br>
<a href="logup.php">logup</a>
 <center><input  type="submit" value="send"></center>


</fieldset>
   

    
</form>




<?php
$username;
$password;
$jsonarr;
$arruser;