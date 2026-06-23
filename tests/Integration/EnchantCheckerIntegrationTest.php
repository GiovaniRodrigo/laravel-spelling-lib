<?php

namespace Giovani\Spelling\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\Checkers\EnchantChecker;
use RuntimeException;

class EnchantCheckerIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        if (!extension_loaded('enchant')) {
            $this->markTestSkipped('Extensão Enchant não disponível para teste de integração.');
        }
    }

    public function testValidatesCorrectWordWithSystemDictionary(): void
    {
        try {
            $checker = new EnchantChecker('pt_BR');
            $this->assertTrue($checker->isValid('casa'));
        } catch (RuntimeException $e) {
            $this->markTestSkipped('Dicionário pt_BR não encontrado no sistema: ' . $e->getMessage());
        }
    }

    public function testIdentifiesSpellingError(): void
    {
        try {
            $checker = new EnchantChecker('pt_BR');
            // 'caza' com Z deve ser inválido no dicionário pt_BR
            $this->assertFalse($checker->isValid('caza'));
        } catch (RuntimeException $e) {
            $this->markTestSkipped('Dicionário pt_BR não disponível.');
        }
    }

    public function testProvidesSuggestionsForMisspelledWord(): void
    {
        try {
            $checker = new EnchantChecker('pt_BR');
            $suggestions = $checker->getSuggestions('caza');
            $this->assertIsArray($suggestions);
            $this->assertContains('casa', $suggestions);
        } catch (RuntimeException $e) {
            $this->markTestSkipped('Dicionário pt_BR não disponível.');
        }
    }
}
