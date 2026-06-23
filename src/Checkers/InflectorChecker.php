<?php

namespace Giovani\Spelling\Checkers;

use Giovani\Spelling\Contracts\SpellingCheckerInterface;
use Doctrine\Inflector\Inflector;
use Doctrine\Inflector\InflectorFactory;

class InflectorChecker implements SpellingCheckerInterface
{
    private Inflector $inflector;

    public function __construct(?Inflector $inflector = null)
    {
        $this->inflector = $inflector ?? InflectorFactory::create()->build();
    }

    /**
     * @inheritDoc
     */
    public function isValid(string $word): bool
    {
        return !empty($word) && mb_strlen($word) > 0;
    }

    /**
     * @inheritDoc
     */
    public function getSuggestions(string $word): array
    {
        return [];
    }
}
