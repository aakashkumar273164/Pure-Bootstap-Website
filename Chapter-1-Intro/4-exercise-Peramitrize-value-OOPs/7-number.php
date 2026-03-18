<?php
  class number
  {
    public function DisplayNum($n)
    {
        $this->num = $n;
    }

    public function DispNumber()
    {
        while($this->num <= 10) 
        {
            echo ($this->num);
            $this->num++;

        }
    }
  }

$Ins = new number();
$Ins->DisplayNum(1);
$Ins->DispNumber();



?>