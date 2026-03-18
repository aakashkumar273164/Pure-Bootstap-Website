<h2>Destroying Session....</h2>
<?php
 session_start();

 unset($_SESSION['username']);
 unset($_SESSION['password']);

 echo "<h3>Session Destroyed</h3>";
 ?>
 
 <br/>

 <a href="index.php">Back</a>