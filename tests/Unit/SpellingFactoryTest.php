<?php

namespace Giovani\Spelling\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Giovani\Spelling\SpellingFactory;
use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class SpellingFactoryTest extends TestCase
{
    public function testCreatesDefaultChecker(): void
    {
        $checker = SpellingFactory::createDefault();
        $this->assertInstanceOf(SpellingCheckerInterface::class, $checker);
    }
}
