<?php
namespace Project_calculator\classes;

class Calculator {
    public function add($a, $b) {
        return $a + $b;
    }

    public function subtract($a, $b) {
        return $a - $b;
    }

    public function multiply($a, $b) {
        return $a * $b;
    }

    public function divide($a, $b) {
        if ($b == 0) {
            // De \ voor Exception is nodig omdat we in een namespace zitten.
            // Zonder \ zoekt PHP naar Project_calculator\classes\Exception, en die bestaat niet.
            throw new \Exception("Delen door nul is niet mogelijk!");
        }
        return $a / $b;
    }
}