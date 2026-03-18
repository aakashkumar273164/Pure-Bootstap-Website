<?php
 $matrix =  array
(
    array(10,20,30),
    array(40,50,60),
    array(70,80,90)
);

$rows=3;
$cols=3;
$transpose;

   echo "Original Matrix are:"."<br/>";

  for ($i = 0; $i < $cols; $i++)
{
    for ($j = 0; $j < $rows; $j++)
    {
        echo $matrix[$i][$j]."&nbsp";                          
    }
    echo "<br/>";
}

 echo "Transpose Matrix are:"."<br/>";

for ($i = 0; $i < $cols; $i++) 
{
    for ($j = 0; $j < $rows; $j++) 
    {
       $transpose = $matrix[$j][$i] ;
     echo  $transpose = $matrix[$j][$i]."&nbsp";

    }
    echo "<br>";
}
?>

 
 