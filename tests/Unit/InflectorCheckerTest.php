<?php

namespace Giovani\Spelling\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\Checkers\InflectorChecker;
use Doctrine\Inflector\InflectorFactory;

class InflectorCheckerTest extends TestCase
{
    public function testIsValidWithNormalWord(): void
    {
        $checker = new InflectorChecker();
        $this->assertTrue($checker->isValid('computador'));
    }

    public function testIsInvalidWithEmptyString(): void
    {
        $checker = new InflectorChecker();
        $this->assertFalse($checker->isValid(''));
    }

    public function testInjectionOfCustomInflector(): void
    {
        $inflector = InflectorFactory::create()->build();
        $checker = new InflectorChecker($inflector);
        
        $this->assertTrue($checker->isValid('test'));
    }

    public function testReturnsEmptySuggestions(): void
    {
        $checker = new InflectorChecker();
        $this->assertEquals([], $checker->getSuggestions('any'));
    }
}
