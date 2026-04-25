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
}
