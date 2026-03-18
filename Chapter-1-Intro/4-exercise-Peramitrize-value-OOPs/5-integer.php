<?php
  class number
  {
    public function IntegerNumber($i,$a)
    {
        $this->num1 = $i;
        $this->num2 = $a; 
    }

    public function DispNumber()
    {
        if($this->num1  == $this->num2)
        {
            echo  "Both integer are equal";
        }

        else
        {
            echo  "Both  integer are not equal";
        }
    }
  }

  $Ins = new number();
  $Ins->IntegerNumber(10,1);
  $Ins->DispNumber();






?>
