<?php
   class SimpleClass{
    
    public $var = 'a default value';  

    public function displayVar()
    {
        echo $this->var;
    }
   }

   $instance = new SimpleClass();

   $assigned = $instance;

   $reference = &$instance;

   var_dump($instance);

   var_dump($assigned);  

   var_dump($reference);

   ?>