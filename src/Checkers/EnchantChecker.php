<?php

namespace Giovani\Spelling\Checkers;

use Giovani\Spelling\Contracts\SpellingCheckerInterface;
use RuntimeException;

class EnchantChecker implements SpellingCheckerInterface
{
    private $broker;
    private $dictionary;

    public function __construct(string $language = 'pt_BR')
    {
        if (!extension_loaded('enchant')) {
            throw new RuntimeException("Enchant extension is not loaded.");
        }

        $this->broker = enchant_broker_init();
        if (!enchant_broker_dict_exists($this->broker, $language)) {
            throw new RuntimeException("Dictionary for language '$language' not found.");
        }

        $this->dictionary = enchant_broker_request_dict($this->broker, $language);
    }

    public function __destruct()
    {
        if ($this->broker && $this->dictionary) {
            enchant_broker_free_dict($this->dictionary);
            enchant_broker_free($this->broker);
        }
    }

    /**
     * @inheritDoc
     */
    public function isValid(string $word): bool
    {
        return enchant_dict_check($this->dictionary, $word);
    }

    /**
     * @inheritDoc
     */
    public function getSuggestions(string $word): array
    {
        $suggestions = enchant_dict_suggest($this->dictionary, $word);
        
        return is_array($suggestions) ? $suggestions : [];
    }
}
