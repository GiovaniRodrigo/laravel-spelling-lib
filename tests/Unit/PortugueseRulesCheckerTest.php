<?php

namespace Giovani\Spelling\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\Checkers\PortugueseRulesChecker;

class PortugueseRulesCheckerTest extends TestCase
{
    private PortugueseRulesChecker $checker;

    protected function setUp(): void
    {
        $this->checker = new PortugueseRulesChecker();
    }

    public function testRejectsTrema(): void
    {
        $this->assertFalse($this->checker->isValid('lingüiça'));
        $this->assertFalse($this->checker->isValid('cinqüenta'));
        $this->assertTrue($this->checker->isValid('linguiça'));
    }

    public function testRejectsOldAccentsOnDiphthongs(): void
    {
        $this->assertFalse($this->checker->isValid('idéia'));
        $this->assertFalse($this->checker->isValid('assembléia'));
        $this->assertFalse($this->checker->isValid('heróico'));
        $this->assertFalse($this->checker->isValid('jibóia'));
        
        $this->assertTrue($this->checker->isValid('ideia'));
        $this->assertTrue($this->checker->isValid('heroico'));
    }

    public function testRejectsSpecificHyphenErrors(): void
    {
        $this->assertFalse($this->checker->isValid('antiinflamatório'));
        $this->assertFalse($this->checker->isValid('auto-escola'));
    }

    public function testRejectsCapitalizedMonthsAndDays(): void
    {
        $this->assertFalse($this->checker->isValid('Janeiro'));
        $this->assertFalse($this->checker->isValid('Segunda-feira'));
        
        $this->assertTrue($this->checker->isValid('janeiro'));
        $this->assertTrue($this->checker->isValid('segunda-feira'));
    }

    public function testAcceptsNormalWords(): void
    {
        $this->assertTrue($this->checker->isValid('casa'));
        $this->assertTrue($this->checker->isValid('carro'));
        $this->assertTrue($this->checker->isValid('Brasil'));
    }

    public function testProvidesSuggestions(): void
    {
        $this->assertContains('linguiça', $this->checker->getSuggestions('lingüiça'));
        $this->assertContains('ideia', $this->checker->getSuggestions('idéia'));
        $this->assertContains('anti-inflamatório', $this->checker->getSuggestions('antiinflamatório'));
        $this->assertContains('autoescola', $this->checker->getSuggestions('auto-escola'));
        $this->assertContains('janeiro', $this->checker->getSuggestions('Janeiro'));
    }
}
