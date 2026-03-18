<?php
  class Number
  {
    public function CheckNumber($i)
    {
        $this->number = $i;
    }
     
    public function DispNumber()
    {
        if($this->number > 0)
        {
            echo $this->number. " number is positive";
        }
        else
        {
            echo $this->number. " number is negative";
        }
            
    }
  }

  $Ins = new Number();
  $Ins->CheckNumber(10);
  $Ins->DispNumber();






?>