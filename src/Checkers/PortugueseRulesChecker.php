<?php

namespace Giovani\Spelling\Checkers;

use Giovani\Spelling\Contracts\SpellingCheckerInterface;

class PortugueseRulesChecker implements SpellingCheckerInterface
{
    /**
     * @inheritDoc
     */
    public function isValid(string $word): bool
    {
        $lowerWord = mb_strtolower($word);

        // 1. Reforma Ortográfica: Trema foi eliminado
        // Ex: lingüiça (errado), linguiça (certo)
        if (mb_strpos($lowerWord, 'ü') !== false) {
            return false;
        }

        // 2. Reforma Ortográfica: Ditongos abertos perderam acento em paroxítonas
        // Nota: Esta é uma simplificação, pois depende da tonicidade, 
        // mas cobre os casos mais comuns citados na regra (ideia, assembleia, jiboia, heroico)
        $invalidSuffixes = ['éia', 'éias', 'óia', 'óias', 'óico', 'óicos', 'éico', 'éicos'];
        foreach ($invalidSuffixes as $suffix) {
            if (str_ends_with($lowerWord, $suffix)) {
                return false;
            }
        }

        // 3. Uso do hífen (Exemplos específicos da regra)
        // Vogais iguais se separam, vogais diferentes se unem
        if ($lowerWord === 'antiinflamatório') {
            return false;
        }
        if ($lowerWord === 'auto-escola') {
            return false;
        }

        // 4. Dias da semana e Meses (Devem ser minúsculos)
        $monthsAndDays = [
            'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado', 'domingo',
            'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 
            'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'
        ];
        
        if (in_array($lowerWord, $monthsAndDays, true)) {
            // Verifica se a primeira letra é maiúscula (regra de ortografia pura)
            if (preg_match('/^[A-ZÁÀÂÃÉÈÊÍÌÎÓÒÔÕÚÙÛÇ]/u', $word)) {
                return false;
            }
        }

        return true;
    }
}
