<?php

use PHPUnit\Framework\TestCase;

    class FirstTest extends TestCase{

        public function testAddition(): void
        {
            $a = 10;
            $b = 20;
            $d = 10;
            $f = 25;
            $c = $a + $b;
            $z = $d + $f;
            $this->assertEquals(30,   $c);
            $this->assertEquals(35,   $z);

        }
    }
