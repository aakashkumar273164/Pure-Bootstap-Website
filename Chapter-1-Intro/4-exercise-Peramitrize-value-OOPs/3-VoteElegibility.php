<?php
  class Age
  {
    public function VoteElegibility($p)
    {
        
        $this->age = $p; 
    }
 
    public function DispElegibility()
    {
        if($this->age  >=18)
        {
          echo $this->age. "He is ready for Vote";
      }
      else{
        echo $this->age. "He is not ready for Vote";
      }
    }
  }

  $Ins = new Age();
  $Ins->VoteElegibility(18);
  $Ins->DispElegibility();







?>