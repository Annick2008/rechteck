<?php

namespace Annick2008\Rechteck;

class Flaeche
{
    private float $laenge;
    private float $breite;

    function __construct($laenge, $breite){
        $this->laenge = $laenge;
        $this->breite = $breite;
    }

    function getFlaeche($laenge, $breite):float{
        return $laenge * $breite;
    }
}
