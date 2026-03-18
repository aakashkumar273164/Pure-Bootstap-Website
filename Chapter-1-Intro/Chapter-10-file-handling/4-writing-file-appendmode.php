<?php
   $myfile = fopen("newfile.txt","a") or die("Unable to open the file!");
   $txt = "Jon Doe\n";
   fwrite($myfile,$txt);
   $txt = "Jane Doe\n";
   fwrite($myfile,$txt);
   fclose($myfile);
?>