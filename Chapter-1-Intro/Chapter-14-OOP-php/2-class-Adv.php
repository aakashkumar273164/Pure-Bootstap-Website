<?php
 class A{
    function foo(){
        if(isset($this)){
            echo '$this is defined(';
            echo get_class($this);
            echo ')';
        }
        else{
            echo '$this is not defined.';
        }
    }
 }

 class B{
    function bar(){
       A::foo();
      
    }
}


  //$a = new A();  // object banaya   

  //$a->foo();  // object se call kiya

  //A::foo();

$b = new B();
$b->bar();
?>