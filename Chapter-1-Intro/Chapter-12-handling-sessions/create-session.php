<h2>Creating Sessions....</h2>

<?php
  $username = "aakashuser";
  $password = "aakashpass";

   session_start();

  $_SESSION['username'] = $username;
  $_SESSION['password'] = $password;

  echo "<br/><h3>Session Created for : $username</h3>";
  
  ?>

  <br/>
  <a href="index.php">Back</a> 