<?php
use PHPUnit\Framework\TestCase;
use Project_calculator\classes\Calculator;

/**
 * Test class voor de Calculator
 * Test of alle methodes correct werken met verschillende soorten invoer.
 */
class CalculatorTest extends TestCase
{
    // ========== ADD (optellen) ==========

    public function testAddTwoPositiveNumbers()
    {
        // Arrange
        $calculator = new Calculator();
        // Act
        $result = $calculator->add(5, 3);
        // Assert
        $this->assertEquals(8, $result, "5 + 3 moet 8 zijn");
    }

    public function testAddNegativeNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->add(-4, -6);
        $this->assertEquals(-10, $result, "-4 + -6 moet -10 zijn");
    }

    public function testAddWithZero()
    {
        $calculator = new Calculator();
        $result = $calculator->add(7, 0);
        $this->assertEquals(7, $result, "7 + 0 moet 7 zijn");
    }

    // ========== SUBTRACT (aftrekken) ==========

    public function testSubtractTwoPositiveNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->subtract(10, 4);
        $this->assertEquals(6, $result, "10 - 4 moet 6 zijn");
    }

    public function testSubtractResultIsNegative()
    {
        $calculator = new Calculator();
        $result = $calculator->subtract(3, 8);
        $this->assertEquals(-5, $result, "3 - 8 moet -5 zijn");
    }

    public function testSubtractNegativeNumber()
    {
        $calculator = new Calculator();
        // min een min wordt plus
        $result = $calculator->subtract(5, -2);
        $this->assertEquals(7, $result, "5 - -2 moet 7 zijn");
    }

    // ========== MULTIPLY (vermenigvuldigen) ==========

    public function testMultiplyTwoPositiveNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->multiply(4, 5);
        $this->assertEquals(20, $result, "4 * 5 moet 20 zijn");
    }

    public function testMultiplyByZero()
    {
        $calculator = new Calculator();
        $result = $calculator->multiply(9, 0);
        $this->assertEquals(0, $result, "9 * 0 moet 0 zijn");
    }

    public function testMultiplyNegativeNumbers()
    {
        $calculator = new Calculator();
        // min keer min wordt plus
        $result = $calculator->multiply(-3, -4);
        $this->assertEquals(12, $result, "-3 * -4 moet 12 zijn");
    }

    // ========== DIVIDE (delen) ==========

    public function testDivideTwoPositiveNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(10, 2);
        $this->assertEquals(5, $result, "10 / 2 moet 5 zijn");
    }

    public function testDivideResultIsDecimal()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(10, 3);
        // 10 / 3 = 3.3333... dus we vergelijken met een kleine marge
        $this->assertEqualsWithDelta(3.333, $result, 0.001, "10 / 3 moet ongeveer 3.333 zijn");
    }

    public function testDivideNegativeNumber()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(-12, 4);
        $this->assertEquals(-3, $result, "-12 / 4 moet -3 zijn");
    }

    public function testDivideByZeroThrowsException()
    {
        $calculator = new Calculator();

        // We VERWACHTEN een fout. Deze regels moeten vóór de Act staan.
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Delen door nul is niet mogelijk!");

        // Act: dit moet de Exception gooien
        $calculator->divide(10, 0);
    }


    // ========== EXTRA ADD TESTS ==========

    public function testAddMixedPositiveAndNegativeNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->add(10, -3);
        $this->assertEquals(7, $result);
    }

    public function testAddDecimalNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->add(2.5, 3.5);
        $this->assertEquals(6, $result);
    }

    // ========== EXTRA SUBTRACT TESTS ==========

    public function testSubtractZeroFromNumber()
    {
        $calculator = new Calculator();
        $result = $calculator->subtract(15, 0);
        $this->assertEquals(15, $result);
    }

    public function testSubtractSameNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->subtract(8, 8);
        $this->assertEquals(0, $result);
    }

    // ========== EXTRA MULTIPLY TESTS ==========

    public function testMultiplyPositiveAndNegativeNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->multiply(5, -3);
        $this->assertEquals(-15, $result);
    }

    public function testMultiplyByOne()
    {
        $calculator = new Calculator();
        $result = $calculator->multiply(12, 1);
        $this->assertEquals(12, $result);
    }

    // ========== EXTRA DIVIDE TESTS ==========

    public function testDivideByNegativeNumber()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(20, -4);
        $this->assertEquals(-5, $result);
    }

    public function testDivideTwoNegativeNumbers()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(-20, -5);
        $this->assertEquals(4, $result);
    }

    public function testDivideByOne()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(25, 1);
        $this->assertEquals(25, $result);
    }

    public function testDivideZeroByNumber()
    {
        $calculator = new Calculator();
        $result = $calculator->divide(0, 5);
        $this->assertEquals(0, $result);
    }

}