<?php
  class Addmistion
  {
    public function __construct($a,$b,$c)
    {
        $this->Hindi = $a;
        $this->English = $b;
        $this->math = $c;
    }

    public function SubCalculate()
    {
         $this->total = $this->Hindi+$this->English+$this->math;
         $this->total2 = $this->Hindi+$this->English;
    }

    public function DispEligibility()
    {
        if($this->total>=190)
            {
                echo "Student can tak Addmistion!!";
            }

            elseif($this->total2>=140)
            {
                echo "Student also can take addmission!!!";
            }

            else
                {
                    echo "Student can not tak addmistion";
                }
    }
  } 

  $Ins = new Addmistion(14,10,100);
  $Ins->SubCalculate();
  $Ins->DispEligibility();


?>