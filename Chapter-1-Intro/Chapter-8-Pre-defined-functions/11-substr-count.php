<?php
  $str = "This is nice";

  echo strlen ($str)."<br/>";

  echo substr_count($str,"is")."<br/>";

  echo substr_count($str,"is",2)."<br/>"; // 2 "is is nice"

  echo substr_count($str,"is",3)."<br/>"; // 1 "s is nice"

  echo substr_count($str,"is",3,3)."<br/>"; // 1 "s i"
  
  
  
?>
