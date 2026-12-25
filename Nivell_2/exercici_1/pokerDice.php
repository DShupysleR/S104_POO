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
    private $lastRoll = null;
    private static $totalRolls = 0;

    public function rollDice() {
        $index = array_rand($this->sides);
        $this->lastRoll = $this->sides[$index];
        self::$totalRolls++;
        return $this->lastRoll;
    }

    public function lastResult() {
        if ($this->lastRoll === null) {
            echo "This dice has not been rolled yet" . PHP_EOL;
        } else {
            echo "The result of the dice is " . $this->lastRoll . PHP_EOL;
        }
    }

    public static function getTotalRolls() {
        return self::$totalRolls;
    }
}

// Creamos cinco dados
$dice = [];
for ($i = 0; $i < 5; $i++) {
    $dice[] = new PokerDice();
}

// Los tiramos todos y mostramos cada resultado
foreach ($dice as $die) {
    $die->rollDice();
    $die->lastResult();
}

echo "Total rolls: " . PokerDice::getTotalRolls() . PHP_EOL;
