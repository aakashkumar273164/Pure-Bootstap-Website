<?php
  class Height
  {
    public function CheckHeight($p)
    {
        $this->height = $p;
    }

    public function DispHeight()
    { 
        if($this->height >= 170)
        {
            echo "Person is large height";
        }

        elseif($this->height >=  150)
        {
            echo "Person is medium height";
        }

        else
        {
            echo "Person is small height";
        }
    }
  }


  $Ins = new Height();
  $Ins->CheckHeight(150);
  $Ins->DispHeight();






?>