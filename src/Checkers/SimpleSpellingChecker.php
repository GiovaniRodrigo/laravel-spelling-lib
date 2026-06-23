<?php

namespace Giovani\Spelling\Checkers;

use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class SimpleSpellingChecker implements SpellingCheckerInterface
{
    /**
     * @var string[]
     */
    private array $words;

    /**
     * @param string[] $words Lista inicial de palavras permitidas
     */
    public function __construct(array $words = [])
    {
        $this->words = array_map('mb_strtolower', $words);
    }

    public function addWord(string $word): void
    {
        $this->words[] = mb_strtolower($word);
    }

    /**
     * @inheritDoc
     */
    public function isValid(string $word): bool
    {
        return in_array(mb_strtolower($word), $this->words, true);
    }

    /**
     * @inheritDoc
     */
    public function getSuggestions(string $word): array
    {
        return [];
    }
}
