<?php

class Persoon
{
    private $naam;
    private $leeftijd;
    private $woonplaats;

    public function __construct($naam)
    {
        $this->naam = $naam;
    }

    public function setLeeftijd($leeftijd)
    {
        $this->leeftijd = $leeftijd;
    }

    public function setWoonplaats($woonplaats)
    {
        $this->woonplaats = $woonplaats;
    }

    public function getOverzicht()
    {
        return $this->naam . " - " . $this->leeftijd . " jaar - " . $this->woonplaats;
    }
}

$namen = ["Isaiah", "Nazli"];

foreach ($namen as $naam) {
    echo $naam ;
}

echo "Loop stopt :))";

$personen = [];
foreach ($namen as $naam) {
    $persoon = new Persoon($naam);
    if ($naam === "Isaiah") {
        $persoon->setLeeftijd(18);
        $persoon->setWoonplaats("Amsterdam");
    } else {
        $persoon->setLeeftijd(19);
        $persoon->setWoonplaats("Rotterdam");
    }
    $personen[] = $persoon;
}

echo "<h2>Overzicht</h2>";
foreach ($personen as $persoon) {
    echo "<p>" . $persoon->getOverzicht() . "</p>";
}

?>