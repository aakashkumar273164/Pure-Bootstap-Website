<?php
   // TERNARY OPERATOR
   // exp1 ? exp2 : exp3

   // $msg = (1==2) ? "true" : "false";

  // $msg = (1==1) ? "true" : "false";

  // echo $msg;

  // $user_mode ='admin';

  $user_mode ='user';

  $welcome_msg = $user_mode == 'admin' ? 'Hello Admin!' : 'Hello User!';

  echo $welcome_msg;
?>