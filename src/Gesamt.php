<?php

namespace Annick2008\Rechteck;
class Gesamt
{
    private array $flaechen = [];
    public function addFlaeche(\Annick2008\Rechteck\Recheck $r):void{
        $this->flaechen[] = $r;
    }


}