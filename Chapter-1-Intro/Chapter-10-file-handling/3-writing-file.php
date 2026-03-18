<?php
   $myfile = fopen("newfile.txt","w") or die("Unable to open the file!");

   $txt = "I'm Jon Doe\n";

   fwrite($myfile,$txt);

   $txt = "I'm Jane Doe\n";

   fwrite($myfile,$txt);
   
   fclose($myfile);
?>