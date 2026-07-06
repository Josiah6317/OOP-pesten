<?php

class Kaart {
    private $waarde;
    private $teken;

    function __construct($waarde, $teken) {
        $this->waarde = $waarde;
        $this->teken = $teken;
    }

    public function GetWaarde() { return $this->waarde; }
    public function GetTeken() { return $this->teken; }

    public function ShowKaart($Zichtbaar = false) {
        if ($Zichtbaar) {
            $bestandsnaam = ($this->waarde == 'X') ? "XX.svg" : $this->teken . $this->waarde . ".svg";
            echo "<img src='img/" . $bestandsnaam . "' alt='" . $this->teken . $this->waarde . "' />";
        } else {
            echo "<img src='img/blauw.svg' alt='Achterkant' />";
        }
    }
}

class Deck{
    public $Kaarten = array();
    private $tekens = array('H', 'S', 'R', 'K');
    private $waardes = array('2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A');

    function __construct() {
        $this->maakNieuwDeck();
    }

    private function maakNieuwDeck() {
        $nr = 0;
        foreach ($this->tekens as $teken) {
            foreach ($this->waardes as $waarde) {
                $this->Kaarten[$nr] = new Kaart($waarde, $teken);
                $nr++;
            }
        }
        // Bonus: 2 jokers
        $this->Kaarten[$nr++] = new Kaart('X', 'J');
        $this->Kaarten[$nr++] = new Kaart('X', 'J');
    }

    public function Schudden() {
        shuffle($this->Kaarten);
        shuffle($this->Kaarten);
    }

    public function Rapen() {
        return array_pop($this->Kaarten);
    }

    public function GeefAlleKaarten() {
        $bovenste = array_pop($this->Kaarten);
        $rest = $this->Kaarten;
        $this->Kaarten = array($bovenste);
        return $rest;
    }

    public function ShowDeck($Zichtbaar = false) {
       
        echo "<deck onclick='window.location.href=`index.php?Kaart=pakken`;'>"; //chatgpt
        foreach ($this->Kaarten as $key => $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart($Zichtbaar);
            echo "</kaart>";
        }
        echo "</deck>";
    }
}

class Hand {
    public $Kaarten = array();
    public $spelerNr;

    function __construct($spelerNr) {
        $this->spelerNr = $spelerNr;
    }

    public function ToevoegenAanHand($kaart) {
        if ($kaart) array_push($this->Kaarten, $kaart);
    }

    public function VerwijderVanHand($id) {
        $kaart = $this->Kaarten[$id];
        unset($this->Kaarten[$id]);
        $this->herschikHand();
        return $kaart;
    }

    private function herschikHand() {
        $nr = 0;
        $tijdelijkDeck = $this->Kaarten;
        $this->Kaarten = [];
        foreach ($tijdelijkDeck as $kaart) {
            $this->Kaarten[$nr] = $kaart;
            $nr++;
        }
    }

    
    public function ShowHand($beurtId) {
        echo "<hand class='P" . $this->spelerNr . "'>";
        foreach ($this->Kaarten as $key => $kaart) {
            $isAanBeurt = ($this->spelerNr == $beurtId);
            $onclick = $isAanBeurt ? "onclick='window.location.href=\"index.php?Kaart=$key\"'" : "";
            echo "<kaart $onclick>";
            $kaart->ShowKaart($isAanBeurt);
            echo "</kaart>";
        }
        echo "</hand>";
    }
}

class Aflegstapel {
    public $Kaarten;

    function __construct() {
        $this->Kaarten = array();
    }

    function PlaatsKaart($kaart) {
        $this->Kaarten[] = $kaart;
    }

    function GeefAlleKaarten() {
        $alleKaarten = array();
        $laatsteIndex = count($this->Kaarten) - 1;
        foreach ($this->Kaarten as $index => $kaart) {
            if ($index != $laatsteIndex) {
                $alleKaarten[] = $kaart;
                unset($this->Kaarten[$index]);
            }
        }
        $this->Kaarten = array_values($this->Kaarten);
        return $alleKaarten;
    }

    function ShowAflegstapel() {
        echo "<aflegstapel>";
        foreach ($this->Kaarten as $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart(true);
            echo "</kaart>";
        }
        echo "</aflegstapel>";
    }
}

class Spelleider {
    public $Deck, $Aflegstapel, $Spelers = array(), $beurt; //achter elkaae gezet omdat het mooier eruit zag
    public $winnaar = null;
    private $LR = true; // je kan het false maken om de beurten om te draaien

    function __construct($SpelersAantal) {
        $this->Deck = new Deck();
        $this->Deck->Schudden();
        $this->Aflegstapel = new Aflegstapel(); //ai gevraagd en heb dit gebruikt want elke andere brook mijn code

        
        for ($i = 0; $i < $SpelersAantal; $i++) {
            $this->Spelers[$i] = new Hand($i);
            for ($j = 0; $j < 7; $j++) {
                $this->Spelers[$i]->ToevoegenAanHand($this->Deck->Rapen());
            }
        }

        // Eerste kaart op de aflegstapel leggen
        $this->Aflegstapel->PlaatsKaart($this->Deck->Rapen());

    
        $this->beurt = 0;
    }

    
    public function Klik($waarde) {
      if ($this->winnaar !== null) return;

      if($waarde=="pakken"){
  $this->kaartPakkenZonderBeurtwissel($this->beurt);
  $this->volgendeSpeler();
}else{
  $this->speelKaart($waarde);
}

    }


    private function kaartPakken() {
        $this->kaartPakkenZonderBeurtwissel($this->beurt);
        $this->VolgendeSpeler();
    }

    private function kaartPakkenZonderBeurtwissel($spelerId) {
        if (count($this->Deck->Kaarten) < 3) {
            $kaarten = $this->Aflegstapel->GeefAlleKaarten();
            foreach ($kaarten as $kaart) {
                array_push($this->Deck->Kaarten, $kaart);
            }
            $this->Deck->Schudden();
        }

        $this->Spelers[$spelerId]->ToevoegenAanHand($this->Deck->Rapen());
    }

    private function geefStrafkaarten($spelerId, $aantal) {
        for ($i = 0; $i < $aantal; $i++) {
            $this->kaartPakkenZonderBeurtwissel($spelerId);
        }
    }

    private function isPestkaart($kaart) {
        return in_array($kaart->GetWaarde(), array('2', '8', '10', 'J', 'K', 'A', 'X'));
    }

    private function magKaartOpKaart($kaart, $bovenste) {
        return $kaart->GetWaarde() == 'J'
            || $kaart->GetWaarde() == 'X'
            || $kaart->GetWaarde() == $bovenste->GetWaarde()
            || $kaart->GetTeken() == $bovenste->GetTeken();
    }

    private function heeftSpeelbareKaart($spelerId) {
        $bovenste = end($this->Aflegstapel->Kaarten);
        foreach ($this->Spelers[$spelerId]->Kaarten as $kaart) {
            if ($this->magKaartOpKaart($kaart, $bovenste)) return true;
        }
        return false;
    }
// dacht was beter om een function van 10 te maken want het moet veel doen
    private function wasmachine() { 
        $doorgeven = array();
        $aantal = count($this->Spelers);

        for ($i = 0; $i < $aantal; $i++) {
            if (count($this->Spelers[$i]->Kaarten) > 0) {
                $randomKaart = array_rand($this->Spelers[$i]->Kaarten);
                $doorgeven[$i] = $this->Spelers[$i]->VerwijderVanHand($randomKaart);
            }
        }

        foreach ($doorgeven as $spelerId => $kaart) {
            $ontvanger = ($spelerId + 1) % $aantal;
            $this->Spelers[$ontvanger]->ToevoegenAanHand($kaart);
        }
    }

    private function controleerWinnaar($spelerId, $gespeeldeKaart) {
        if (count($this->Spelers[$spelerId]->Kaarten) == 0) {
            if ($this->isPestkaart($gespeeldeKaart)) {
                $this->geefStrafkaarten($spelerId, 2);
                return false;
            }

            $this->winnaar = $spelerId;
            return true;
        }

        return false;
    }

  
    private function speelKaart($kaartid) {
        $hand = $this->Spelers[$this->beurt];
        if (!isset($hand->Kaarten[$kaartid])) return;

        $kaart = $hand->Kaarten[$kaartid];
        $bovenste = end($this->Aflegstapel->Kaarten);

  
        $magSpelen = empty($this->Aflegstapel->Kaarten)
            || $this->magKaartOpKaart($kaart, $bovenste);

        if ($magSpelen) {
            $spelerId = $this->beurt;
            $gespeeldeKaart = $hand->VerwijderVanHand($kaartid);
            $this->Aflegstapel->PlaatsKaart($gespeeldeKaart);

            if ($this->controleerWinnaar($spelerId, $gespeeldeKaart)) return;

            switch ($gespeeldeKaart->GetWaarde()) {
                case '2':
                    $this->VolgendeSpeler();
                    $this->geefStrafkaarten($this->beurt, 2);
                    break;
                case '8':
                    $this->VolgendeSpeler();
                    $this->VolgendeSpeler();
                    break;
                case '10':
                    $this->wasmachine();
                    $this->VolgendeSpeler();
                    break;
                case 'A':
                    $this->LR = !$this->LR;
                    $this->VolgendeSpeler();
                    break;
                case 'K':
                  
                    if (!$this->heeftSpeelbareKaart($this->beurt)) {
                        $this->kaartPakkenZonderBeurtwissel($this->beurt);
                        $this->VolgendeSpeler();
                    }
                    break;
                case 'X': 
                    $this->VolgendeSpeler();
                    $this->geefStrafkaarten($this->beurt, 5);
                    break;
                default:
                    $this->VolgendeSpeler();
                    break;
            }
        }
    }

    public function VolgendeSpeler() {
        $aantal = count($this->Spelers);
        if ($this->LR) {
            $this->beurt = ($this->beurt >= $aantal - 1) ? 0 : $this->beurt + 1;
        } else {
            $this->beurt = ($this->beurt <= 0) ? $aantal - 1 : $this->beurt - 1;
        }
    }

    public function Show() {
        foreach ($this->Spelers as $speler) {
            $speler->ShowHand($this->beurt);
        }
        echo "<tafel>";
        $this->Deck->ShowDeck(false);
        $this->Aflegstapel->ShowAflegstapel();
        echo "</tafel>";
    }
}
   // <a href="index.php?reset=1" class="reset-link">Reset Game</a> //( href="index.php?reset=">Reset Game ) breekt steeds
