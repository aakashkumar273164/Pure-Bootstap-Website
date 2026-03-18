<h2>Accessing Cookie....</h2>

<?php
 
  if(isset($_COOKIE['username']) && isset($_COOKIE['password']))
  {
  echo "Welcome <b><i>" .$_COOKIE['username']."</i></b> !";
  echo "<br/>";
  echo "Your Password is : <b><i>".$_COOKIE['password']."</b>!";

  }
  else{
    echo "<b style='color:red'>Cookies not available...!!</b>";
  }

 
  ?>

  <br/>
  <a href="index.php">Back</a>