<?php

namespace Giovani\Spelling\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\Checkers\CompositeSpellingChecker;
use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class CompositeSpellingCheckerTest extends TestCase
{
    private CompositeSpellingChecker $composite;

    protected function setUp(): void
    {
        $this->composite = new CompositeSpellingChecker();
    }

    public function testEmptyCompositeReturnsFalse(): void
    {
        $this->assertFalse($this->composite->isValid('qualquer-palavra'));
    }

    public function testReturnsTrueWhenAllCheckersSucceed(): void
    {
        $checker1 = $this->createMock(SpellingCheckerInterface::class);
        $checker1->expects($this->once())->method('isValid')->willReturn(true);

        $checker2 = $this->createMock(SpellingCheckerInterface::class);
        $checker2->expects($this->once())->method('isValid')->willReturn(true);

        $this->composite->addChecker($checker1);
        $this->composite->addChecker($checker2);

        $this->assertTrue($this->composite->isValid('palavra-valida'));
    }

    public function testShortCircuitsAndReturnsFalseWhenOneCheckerFails(): void
    {
        $checker1 = $this->createMock(SpellingCheckerInterface::class);
        $checker1->expects($this->once())->method('isValid')->willReturn(false);

        $checker2 = $this->createMock(SpellingCheckerInterface::class);
        // O segundo checker não deve ser chamado se o primeiro falhar (Short-circuit)
        $checker2->expects($this->never())->method('isValid');

        $this->composite->addChecker($checker1);
        $this->composite->addChecker($checker2);

        $this->assertFalse($this->composite->isValid('palavra-invalida'));
    }

    public function testCanAddMultipleCheckersFluently(): void
    {
        $checker = $this->createMock(SpellingCheckerInterface::class);
        $this->composite->addChecker($checker);
        
        // Verificação via reflexão ou comportamento
        $checker->method('isValid')->willReturn(true);
        $this->assertTrue($this->composite->isValid('teste'));
    }
}
