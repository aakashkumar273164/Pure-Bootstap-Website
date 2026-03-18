<?php
   class SimpleClass{
    public $var = 'a default value';

    public function displayVar(){
        echo $this->var;
    }
   }

   class ExtendClass extends SimpleClass{
    public function displayVar2(){
        echo "Hello From ExtendClass!";
    }
   }

   $extended = new ExtendClass();
   $extended->displayVar();
   echo "</br>";
   $extended->displayVar2();

   ?>