<?php
  
  $a = 10;
  $b = 20;
  
   function Sum(){
    global $a, $b;
    $b = $a + $b;
   }

   Sum();
   echo $b;

?>