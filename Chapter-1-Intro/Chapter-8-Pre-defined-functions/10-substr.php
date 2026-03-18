<?php
   echo substr("abcdef",-1)."<br/>"; // f

   echo substr("abcdef",-2)."<br/>"; // ef

   echo substr("abcdef",-3,1)."<br/>"; // ef

   echo substr("abcdef",-2,1)."<br/>"; // e

   echo substr("abcdef",0,-1)."<br/>"; // abcde

   echo substr("abcdef",2,-1)."<br/>"; // cde

   echo substr("abcdef",4,-4)."<br/>"; // false

   echo substr("abcdef",-3,-1)."<br/>"; // de

   echo substr("abcdef",-2,2)."<br/>"; // de
?>