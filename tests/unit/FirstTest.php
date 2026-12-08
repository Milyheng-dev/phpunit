<?php

use PHPUnit\Framework\TestCase;

class FirstTest extends TestCase
{
    public function testAddition(): void
    {
        
    try{
        $d = 10;
        $f = 25;

        $z = $d + $f;
        $this->assertEquals(35, $z);
        }
        catch (Exception $e) {
            $this->fail('Exception thrown: ' . $e->getMessage());
        }
    }

    public function testSubtraction(): void
    {
    try{
        $d = 25;
        $f = 10;

        $z = $d - $f;

        $this->assertEquals(20, $z);}
        catch (Exception $e) {
            $this->fail('Exception thrown: ' . $e->getMessage());
        }
    }

    public function testMultiplication(): void
    {
    try{
        $d = 10;
        $f = 25;

        $z = $d * $f;

        $this->assertEquals(250, $z);
    } catch (Exception $e) {
        $this->fail('Exception thrown: ' . $e->getMessage());
    }
    }

    public function testDivision(): void
    {
    try{
        $d = 25;
        $f = 10;

        $z = $d / $f;

        $this->assertEquals(2.5, $z);
    } catch (Exception $e) {
        $this->fail('Exception thrown: ' . $e->getMessage());
    }
    }

    public function testDivisionByZero(): void
    {
        try{
        $d = 10;
        $f = 0;

        $this->expectException(DivisionByZeroError::class);

        $z = $d / $f;
    } catch (Exception $e) {
        $this->fail('Exception thrown: ' . $e->getMessage());
    }
    }
}