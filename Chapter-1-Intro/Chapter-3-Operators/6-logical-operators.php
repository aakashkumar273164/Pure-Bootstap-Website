<?php
//  &&	->AND
//  `	  ->
//  !	  ->  NOT
 
  // $e = false and true;
   
  // $e = true $$ true;

  // $e = true or false;

  // $e = true or true;

  // $e = false or false;

 // $e = !true;

 // $e = !false;

 // $e = true xor true;

 $a = 10;

 $b = 20;

 var_dump($a>5 xor $b>5);

 $e = $a>5 xor $b>5;

 //$e = ($a>5 xor $b>5); =>  xor > =

//$e = ($a>5) xor $b>5; => = > xor 

// var_dump($e);
 
// var_dump($a>5 xor $b>5);

$e = $a<5 xor $b<5;
  
var_dump($e);

?>