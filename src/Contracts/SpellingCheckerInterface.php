<?php

namespace Giovani\Spelling\Contracts;

interface SpellingCheckerInterface
{
    /**
     * Validates if the given word is spelled correctly.
     *
     * @param string $word
     * @return bool
     */
    public function isValid(string $word): bool;

    /**
     * Returns a list of potential corrections for the given word.
     *
     * @param string $word
     * @return string[]
     */
    public function getSuggestions(string $word): array;
}
