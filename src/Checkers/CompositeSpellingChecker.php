<?php

namespace Giovani\Spelling\Checkers;

use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class CompositeSpellingChecker implements SpellingCheckerInterface
{
    /**
     * @var SpellingCheckerInterface[]
     */
    private array $checkers = [];

    public function addChecker(SpellingCheckerInterface $checker): void
    {
        $this->checkers[] = $checker;
    }

    /**
     * @inheritDoc
     */
    public function isValid(string $word): bool
    {
        if (empty($this->checkers)) {
            return false;
        }

        foreach ($this->checkers as $checker) {
            if (!$checker->isValid($word)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function getSuggestions(string $word): array
    {
        $allSuggestions = [];

        foreach ($this->checkers as $checker) {
            $suggestions = $checker->getSuggestions($word);
            $allSuggestions = array_merge($allSuggestions, $suggestions);
        }

        return array_values(array_unique($allSuggestions));
    }
}
