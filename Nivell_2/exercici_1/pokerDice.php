<?php
/* 
Crea la classe PokerDice. Les cares d'un dau de pòquer tenen les següents figures: As, K, Q, J, 7 i 8.
Ha de tenir un mètode que no faci altra cosa que tirar el dau.
Crea també altre mètode que digui quina és la figura que ha sortit en l'última tirada del dau en qüestió.
Després, amplia el programa per a poder tirar cinc daus de pòquer alhora.
A més, volem que la classe PokerDice tingui un mètode que ens permeti veure la quantitat de tirades de TOTS els daus.
*/

class PokerDice {
    private $sides = ["As", "K", "Q", "J", "7", "8"];
    
    public function rollDice() {
        $roll = array_rand($this->sides);
        return $this->sides[$roll];
    }

    public function lastResult() {
        echo "The result of the dice is" . " " . $this->rollDice() . PHP_EOL;
    }

    public function rollFiveDice() {
        for ($i = 1; $i <= 5; $i++) {
            $multiRoll[] = array_rand($this->sides);
            return $this->sides[$multiRoll];
        }
    }
}

$test1 = new PokerDice;
$test1->rollDice();
$test1->lastResult();
$test2 = new PokerDice;
$test2->rollDice();
$test2->lastResult();
