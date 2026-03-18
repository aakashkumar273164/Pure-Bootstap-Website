<?php
   class INFINITE
   {
    public function InfiniteNumber($i)
    {
        $this->$i;
    }
    public function DispNumber()
    {
        while($this->infinite = 1)
        {
            echo "INFINITE";
        } 
    }
    
   }


   $Ins = new INFINITE();
   $Ins->InfiniteNumber(10);
   $Ins->DispNumber();




?>