<?php

namespace Giovani\Spelling;

use Giovani\Spelling\Checkers\CompositeSpellingChecker;
use Giovani\Spelling\Checkers\EnchantChecker;
use Giovani\Spelling\Checkers\InflectorChecker;
use Giovani\Spelling\Checkers\PortugueseRulesChecker;
use Giovani\Spelling\Checkers\SimpleSpellingChecker;
use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class SpellingFactory
{
    /**
     * Cria um validador padrão configurado para pt_BR.
     * 
     * @param string[] $additionalWords Palavras extras permitidas
     * @return SpellingCheckerInterface
     */
    public static function createDefault(array $additionalWords = []): SpellingCheckerInterface
    {
        $composite = new CompositeSpellingChecker();
        
        // Adiciona o verificador de regras básicas de português
        $composite->addChecker(new PortugueseRulesChecker());
        
        // Adiciona o Inflector para normalização
        $composite->addChecker(new InflectorChecker());
        
        // Tenta adicionar o Enchant (se disponível no ambiente)
        try {
            $composite->addChecker(new EnchantChecker('pt_BR'));
        } catch (\Exception $e) {
            // Em ambientes sem Enchant, o sistema continua operando com outros checkers
        }

        // Se houver palavras adicionais, usa o SimpleSpellingChecker
        if (!empty($additionalWords)) {
            $composite->addChecker(new Checkers\SimpleSpellingChecker($additionalWords));
        }

        return $composite;
    }
}
