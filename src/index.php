<?php
// Is niet meer nodig: require_once 'classes/Calculator.php';

// Roep de autoloader aan.
require '../vendor/autoload.php';

// gebruik use om een afkorting van je class te maken
use Project_calculator\classes\Calculator;

$calc = new Calculator();
echo $calc->add(10, 15); // 25

// zonder use
$calc = new Project_calculator\classes\Calculator();
echo $calc->add(10, 15); // 25