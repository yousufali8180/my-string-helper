<?php

namespace MyHelper\Tests;

use PHPUnit\Framework\TestCase;
use MyHelper\StringHelper;

class StringHelperTest extends TestCase
{
    public function testCapitalize()
    {
        $this->assertEquals('Hello', StringHelper::capitalize('hello'));
        $this->assertEquals('World', StringHelper::capitalize('WORLD'));
    }
}
