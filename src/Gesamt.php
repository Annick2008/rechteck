<?php

namespace Annick2008\Rechteck;
class Gesamt
{
    private array $flaechen = [];
    public function addFlaeche(\Annick2008\Rechteck\Recheck $r):void{
        $this->flaechen[] = $r;
    }

    public function getFlaeche():float {
        $sum = 0;

        foreach ($this->flaechen as $flaeche){
            $sum = $sum + $flaeche->getFlaeche();
        }

        return $sum;
    }
}