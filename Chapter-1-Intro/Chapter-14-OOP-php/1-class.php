<?php
   class SimpleClass{
    // PROPERTY

    public $var = 'a default value';

    // METHOD
                                                               
    public function displayVar()
    {
        echo $this->var;
    }
   }

   $b = new SimpleClass();
   $b->displayVar();

   ?>