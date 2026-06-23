<?php

namespace Giovani\Spelling\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\Checkers\SimpleSpellingChecker;

class SimpleSpellingCheckerTest extends TestCase
{
    public function testValidatesWordsInList(): void
    {
        $checker = new SimpleSpellingChecker(['PHP', 'Spelling']);
        
        $this->assertTrue($checker->isValid('php'));
        $this->assertTrue($checker->isValid('spelling'));
        $this->assertFalse($checker->isValid('java'));
    }

    public function testCanAddWordsDynamically(): void
    {
        $checker = new SimpleSpellingChecker();
        $checker->addWord('Dinamico');
        
        $this->assertTrue($checker->isValid('dinamico'));
    }

    public function testReturnsEmptySuggestions(): void
    {
        $checker = new SimpleSpellingChecker(['PHP']);
        $this->assertEquals([], $checker->getSuggestions('PHP'));
        $this->assertEquals([], $checker->getSuggestions('Java'));
    }
}
