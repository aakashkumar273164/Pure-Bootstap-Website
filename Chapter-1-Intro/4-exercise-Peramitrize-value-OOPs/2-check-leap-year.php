<?php
  class year
  {
    public function LeapYear($i)
    {
        $this->year = $i;
    }  

    public function DispYear()
    {
        if(($this->year % 400 == 0 )  ||
        ($this-> year % 4 == 0 && $this->year % 100 != 0)){
            echo $this->year. "is a leap year";
        }
        else
        {
            echo $this->year. "is a not leap year";
        }
    
    }
    }
  
    $Ins = new year();
    $Ins->LeapYear(2024);
    $Ins->DispYear();

?>

 