<h2>Cookies Sessions....</h2>

<?php
  $username = "aakashuser";
  $password = "aakashpass";

  setcookie('username',$username,time()+1*60*60);
  setcookie('password',$password,time()+1*60*60);

  echo "<br/><h3>Cookie Created for : $username</h3>";
  
  ?>

  <br/>
  <a href="index.php">Back</a>