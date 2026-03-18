<?php
   class SimpleClass{
    public $var = 'a default value';

    public function displayVar(){
        echo $this->var;
    }
   }

   class ExtendClass extends SimpleClass{
     // Redifining the parent method
    public function displayVar(){
        echo "Extending Class<br/>";
        parent::displayVar();
    }
   }

   $extended = new ExtendClass();
   $extended->displayVar();
   echo "</br>";
  // $extended->displayVar2();

   ?>