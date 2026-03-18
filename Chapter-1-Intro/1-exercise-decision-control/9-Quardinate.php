<?php
 $x = 10;
 $y = 10;

 if($x>0 && $y>0)
 {
    echo 'points lies in Quadrant first';
 }

 elseif($x<0 && $y>0)
 {
     echo 'points lies in Quadrant second';
 }

 elseif($x<0 && $y<0)
 {
     echo 'points lies in Quadrant third';
 }

 elseif($x==0 && $y==0)
{
    echo 'point lies on origin';
}

 else
 {
     echo 'points lies in Quadrant fourth';
 }

?>
