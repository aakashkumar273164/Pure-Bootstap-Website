<h2>Accessing Session....</h2>

<?php
  session_start();
  if(isset($_SESSION['username']) && isset($_SESSION['password']))
  {
  echo "Welcome <b><i>" .$_SESSION['username']."</i></b> !";
  echo "<br/>";
  echo "Your Password is : <b><i>".$_SESSION['password']."</b>!";

  }
  else{
    echo "<b style='color:red'>Sessions not available...!!</b>";
  }

 
  ?>
 
  <br/>
  <a href="index.php">Back</a>