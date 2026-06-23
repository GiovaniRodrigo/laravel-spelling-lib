<?php

namespace Giovani\Spelling\Checkers;

use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class AmericanEnglishRulesChecker implements SpellingCheckerInterface
{
    /**
     * @inheritDoc
     */
    public function isValid(string $word): bool
    {
        $lowerWord = mb_strtolower($word);

        // 1. Ortografia: Rejeitar variantes britânicas comuns (UK) em favor das americanas (US)
        
        // -our (UK) vs -or (US)
        $britishOur = ['colour', 'honour', 'favour', 'labour', 'neighbour', 'humour'];
        if (in_array($lowerWord, $britishOur, true)) {
            return false;
        }

        // -re (UK) vs -er (US)
        $britishRe = ['centre', 'theatre', 'metre', 'fibre', 'litre'];
        if (in_array($lowerWord, $britishRe, true)) {
            return false;
        }

        // -ise (UK) vs -ize (US)
        $britishIse = ['organise', 'realise', 'recognise', 'prioritise'];
        if (in_array($lowerWord, $britishIse, true)) {
            return false;
        }

        // -yse (UK) vs -yze (US)
        $britishYse = ['analyse', 'paralyse'];
        if (in_array($lowerWord, $britishYse, true)) {
            return false;
        }

        // 2. Uso de Maiúsculas (Capitalization)
        
        // Pronome pessoal "I" (sempre maiúsculo)
        if ($lowerWord === 'i' && $word !== 'I') {
            return false;
        }

        // Dias da semana e meses (Sempre começam com maiúscula em Inglês)
        $capitalizedRequired = [
            'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday',
            'january', 'february', 'march', 'april', 'may', 'june', 
            'july', 'august', 'september', 'october', 'november', 'december'
        ];

        if (in_array($lowerWord, $capitalizedRequired, true)) {
            if (!preg_match('/^[A-Z]/', $word)) {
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
        $suggestions = [];
        $lowerWord = mb_strtolower($word);

        // 1. Ortografia: Sugerir variantes US para variantes UK conhecidas
        $variants = [
            // -our vs -or
            'colour' => 'color', 'honour' => 'honor', 'favour' => 'favor', 
            'labour' => 'labor', 'neighbour' => 'neighbor', 'humour' => 'humor',
            // -re vs -er
            'centre' => 'center', 'theatre' => 'theater', 'metre' => 'meter', 
            'fibre' => 'fiber', 'litre' => 'liter',
            // -ise vs -ize
            'organise' => 'organize', 'realise' => 'realize', 
            'recognise' => 'recognize', 'prioritise' => 'prioritize',
            // -yse vs -yze
            'analyse' => 'analyze', 'paralyse' => 'paralyze'
        ];

        if (isset($variants[$lowerWord])) {
            $suggestions[] = $variants[$lowerWord];
        }

        // 2. Uso de Maiúsculas (Capitalization)
        if ($lowerWord === 'i' && $word !== 'I') {
            $suggestions[] = 'I';
        }

        $capitalizedRequired = [
            'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday',
            'january', 'february', 'march', 'april', 'may', 'june', 
            'july', 'august', 'september', 'october', 'november', 'december'
        ];

        if (in_array($lowerWord, $capitalizedRequired, true)) {
            if (!preg_match('/^[A-Z]/', $word)) {
                $suggestions[] = ucfirst($lowerWord);
            }
        }

        return array_unique($suggestions);
    }
}
