<h2>Destroying Cookies....</h2>
<?php


 setcookie('uesrname',"", time()-3600);
 setcookie('password','', time()-3600);
 
 

 echo "<h3>Deleted Destroyed</h3>";
 ?>
 
 <br/>
 <a href="index.php">Back</a>