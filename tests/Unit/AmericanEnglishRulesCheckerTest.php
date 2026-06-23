<?php

namespace Giovani\Spelling\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\Checkers\AmericanEnglishRulesChecker;

class AmericanEnglishRulesCheckerTest extends TestCase
{
    private AmericanEnglishRulesChecker $checker;

    protected function setUp(): void
    {
        $this->checker = new AmericanEnglishRulesChecker();
    }

    public function testRejectsBritishSpelling(): void
    {
        $this->assertFalse($this->checker->isValid('colour'));
        $this->assertFalse($this->checker->isValid('centre'));
        $this->assertFalse($this->checker->isValid('organise'));
        $this->assertFalse($this->checker->isValid('analyse'));

        $this->assertTrue($this->checker->isValid('color'));
        $this->assertTrue($this->checker->isValid('center'));
        $this->assertTrue($this->checker->isValid('organize'));
        $this->assertTrue($this->checker->isValid('analyze'));
    }

    public function testEnforcesCapitalization(): void
    {
        // Pronome I
        $this->assertFalse($this->checker->isValid('i'));
        $this->assertTrue($this->checker->isValid('I'));

        // Dias e Meses
        $this->assertFalse($this->checker->isValid('monday'));
        $this->assertTrue($this->checker->isValid('Monday'));
        $this->assertFalse($this->checker->isValid('january'));
        $this->assertTrue($this->checker->isValid('January'));
    }

    public function testAcceptsGeneralWords(): void
    {
        $this->assertTrue($this->checker->isValid('apple'));
        $this->assertTrue($this->checker->isValid('car'));
    }

    public function testProvidesSuggestions(): void
    {
        $this->assertContains('color', $this->checker->getSuggestions('colour'));
        $this->assertContains('center', $this->checker->getSuggestions('centre'));
        $this->assertContains('organize', $this->checker->getSuggestions('organise'));
        $this->assertContains('analyze', $this->checker->getSuggestions('analyse'));
        $this->assertContains('I', $this->checker->getSuggestions('i'));
        $this->assertContains('Monday', $this->checker->getSuggestions('monday'));
    }
}
