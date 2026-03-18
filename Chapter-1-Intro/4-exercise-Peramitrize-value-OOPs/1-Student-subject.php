<?php
   class Result
   {
    // public $hindi = 50;
    // public $english = 40;
    // public $math = 60;
    // public $chem = 70;
    // public $phy = 53;
    // var $sumNumber;

    public function InsMark($i,$a)
    {
        $this->hindi=$i;
        $this->english=$a;
    }

    public function AddMark()
    {
        $this->sumNumber = $this->hindi+$this->english;
    }

    public function DispMark()
    {
        echo $this->sumNumber;
    }
   }
    $Ins = new Result();
    
    $Ins->InsMark(90,90);
    $Ins->AddMark();
    $Ins->DispMark();
    

    // $this->sumNumber = $this->hindi+$this->english+$this->math+$this->chem+$this->phy;

   
?>