<?php
  class Nested
  {
    public function __construct($a,$b,$c)
    {
        $this->num1 = $a;
        $this->num2 = $b;
        $this->num3 = $c;
    }

    public function DispElse()
    {
        if($this->num1 > $this->num2  && $this->num1 > $this->num3)
            {
                echo $a. 'is greatest';

                if($this->num1   > $this->num3)
                    {
                        echo $a. 'is greatest';
                    }

                    else
                        {
                            echo $c. 'is greatest';
                        }
            }

        else
        {
            if($this->num1 > $this->num3)
            {
                 echo $a. 'is greatest';
            }
        }
    }
  }

$Ins = new Nested(1,2,3);
$Ins->DispElse();



?>