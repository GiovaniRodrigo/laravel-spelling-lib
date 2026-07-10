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

        // 5. Reforma Ortográfica: Acentuação
        if ($this->hasObsoleteAccentuation($lowerWord)) {
            return false;
        }

        return true;
    }

    /**
     * Regras de acentuação trazidas pelo Acordo Ortográfico de 1990,
     * além do trema e dos ditongos abertos já tratados acima.
     */
    private function hasObsoleteAccentuation(string $lowerWord): bool
    {
        // 5.1. Hiato "oo"/"eem": perdeu-se o acento circunflexo
        // Ex: vôo (errado), voo (certo); crêem (errado), creem (certo)
        if (preg_match('/(ôo|êem)s?$/u', $lowerWord)) {
            return true;
        }

        // 5.2. Acento diferencial facultativo eliminado em pares homógrafos
        // Mantido apenas em "pôde"/"pode" e "pôr"/"por"
        $obsoleteDifferentials = ['pára', 'páras', 'pêlo', 'pêlos', 'pêra', 'pêras', 'pólo', 'pólos', 'côa', 'côas'];
        if (in_array($lowerWord, $obsoleteDifferentials, true)) {
            return true;
        }

        // 5.3. "i"/"u" tônicos precedidos de ditongo em paroxítonas perderam o acento
        // Ex: baiúca (errado), baiuca (certo); feiúra (errado), feiura (certo)
        $obsoleteDiphthongStress = ['baiúca', 'baiúcas', 'feiúra', 'feiúras', 'bocaiúva'];
        if (in_array($lowerWord, $obsoleteDiphthongStress, true)) {
            return true;
        }

        // 5.4. "u" tônico após "g"/"q" antes de "e"/"i" perdeu o acento agudo
        // Ex: apazigúe (errado), apazigue (certo)
        $obsoleteGuQuAccent = ['apazigúe', 'apazigúes', 'averigúe', 'averigúes', 'enxagúe', 'enxagúes', 'oblíqúe', 'oblíqúes'];
        if (in_array($lowerWord, $obsoleteGuQuAccent, true)) {
            return true;
        }

        return false;
    }

    /**
     * @inheritDoc
     */
    public function getSuggestions(string $word): array
    {
        $suggestions = [];
        $lowerWord = mb_strtolower($word);

        // 1. Reforma Ortográfica: Trema foi eliminado
        if (mb_strpos($lowerWord, 'ü') !== false) {
            $suggestions[] = str_replace(['ü', 'Ü'], ['u', 'U'], $word);
        }

        // 2. Reforma Ortográfica: Ditongos abertos
        $replacements = [
            'éia' => 'eia', 'éias' => 'eias',
            'óia' => 'oia', 'óias' => 'oias',
            'óico' => 'oico', 'óicos' => 'oicos',
            'éico' => 'eico', 'éicos' => 'eicos'
        ];
        foreach ($replacements as $invalid => $valid) {
            if (str_ends_with($lowerWord, $invalid)) {
                $suggestions[] = mb_substr($word, 0, -mb_strlen($invalid)) . $valid;
            }
        }

        // 3. Uso do hífen
        if ($lowerWord === 'antiinflamatório') {
            $suggestions[] = 'anti-inflamatório';
        }
        if ($lowerWord === 'auto-escola') {
            $suggestions[] = 'autoescola';
        }

        // 4. Dias da semana e Meses (Devem ser minúsculos)
        $monthsAndDays = [
            'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado', 'domingo',
            'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho',
            'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'
        ];

        if (in_array($lowerWord, $monthsAndDays, true)) {
            if (preg_match('/^[A-ZÁÀÂÃÉÈÊÍÌÎÓÒÔÕÚÙÛÇ]/u', $word)) {
                $suggestions[] = mb_strtolower($word);
            }
        }

        // 5. Reforma Ortográfica: Acentuação
        if (preg_match('/(ôo|êem)s?$/u', $lowerWord)) {
            $suggestions[] = str_replace(['ôo', 'êem'], ['oo', 'eem'], $word);
        }

        $differentialReplacements = [
            'pára' => 'para', 'páras' => 'paras',
            'pêlo' => 'pelo', 'pêlos' => 'pelos',
            'pêra' => 'pera', 'pêras' => 'peras',
            'pólo' => 'polo', 'pólos' => 'polos',
            'côa' => 'coa', 'côas' => 'coas',
        ];
        if (isset($differentialReplacements[$lowerWord])) {
            $suggestions[] = $differentialReplacements[$lowerWord];
        }

        $diphthongStressReplacements = [
            'baiúca' => 'baiuca', 'baiúcas' => 'baiucas',
            'feiúra' => 'feiura', 'feiúras' => 'feiuras',
            'bocaiúva' => 'bocaiuva',
        ];
        if (isset($diphthongStressReplacements[$lowerWord])) {
            $suggestions[] = $diphthongStressReplacements[$lowerWord];
        }

        $guQuAccentReplacements = [
            'apazigúe' => 'apazigue', 'apazigúes' => 'apazigues',
            'averigúe' => 'averigue', 'averigúes' => 'averigues',
            'enxagúe' => 'enxague', 'enxagúes' => 'enxagues',
            'oblíqúe' => 'oblique', 'oblíqúes' => 'obliques',
        ];
        if (isset($guQuAccentReplacements[$lowerWord])) {
            $suggestions[] = $guQuAccentReplacements[$lowerWord];
        }

        return array_unique($suggestions);
    }
}
