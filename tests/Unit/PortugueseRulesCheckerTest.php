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

    public function testRejectsObsoleteCircumflexOnOoAndEemHiatus(): void
    {
        $this->assertFalse($this->checker->isValid('vôo'));
        $this->assertFalse($this->checker->isValid('enjôo'));
        $this->assertFalse($this->checker->isValid('crêem'));
        $this->assertFalse($this->checker->isValid('vêem'));

        $this->assertTrue($this->checker->isValid('voo'));
        $this->assertTrue($this->checker->isValid('enjoo'));
        $this->assertTrue($this->checker->isValid('creem'));
        $this->assertTrue($this->checker->isValid('veem'));
    }

    public function testRejectsObsoleteDifferentialAccent(): void
    {
        $this->assertFalse($this->checker->isValid('pára'));
        $this->assertFalse($this->checker->isValid('pêlo'));
        $this->assertFalse($this->checker->isValid('pêra'));
        $this->assertFalse($this->checker->isValid('pólo'));
        $this->assertFalse($this->checker->isValid('côa'));

        $this->assertTrue($this->checker->isValid('para'));
        $this->assertTrue($this->checker->isValid('pelo'));

        // Acento diferencial mantido: distingue verbo de preposição/presente
        $this->assertTrue($this->checker->isValid('pôde'));
        $this->assertTrue($this->checker->isValid('pôr'));
    }

    public function testRejectsObsoleteAccentOnStressedIouAfterDiphthong(): void
    {
        $this->assertFalse($this->checker->isValid('baiúca'));
        $this->assertFalse($this->checker->isValid('feiúra'));

        $this->assertTrue($this->checker->isValid('baiuca'));
        $this->assertTrue($this->checker->isValid('feiura'));
    }

    public function testRejectsObsoleteAcuteAccentAfterGuAndQu(): void
    {
        $this->assertFalse($this->checker->isValid('apazigúe'));
        $this->assertFalse($this->checker->isValid('averigúe'));
        $this->assertFalse($this->checker->isValid('enxagúe'));

        $this->assertTrue($this->checker->isValid('apazigue'));
        $this->assertTrue($this->checker->isValid('averigue'));
        $this->assertTrue($this->checker->isValid('enxague'));
    }

    public function testProvidesAccentuationSuggestions(): void
    {
        $this->assertContains('voo', $this->checker->getSuggestions('vôo'));
        $this->assertContains('creem', $this->checker->getSuggestions('crêem'));
        $this->assertContains('para', $this->checker->getSuggestions('pára'));
        $this->assertContains('pelo', $this->checker->getSuggestions('pêlo'));
        $this->assertContains('baiuca', $this->checker->getSuggestions('baiúca'));
        $this->assertContains('apazigue', $this->checker->getSuggestions('apazigúe'));
    }
}
