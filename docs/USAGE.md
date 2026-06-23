# Guia de Uso

### Uso Simplificado (Recomendado)
A `SpellingFactory` entrega um validador pronto com as melhores configurações padrão para **Português Brasileiro**.

```php
use Giovani\Spelling\SpellingFactory;

// Cria o checker padrão (PortugueseRules + Inflector + Enchant pt_BR)
// O PortugueseRulesChecker já valida automaticamente a Reforma Ortográfica.
$checker = SpellingFactory::createDefault();

if ($checker->isValid('ideia')) { // true (pós-reforma)
    echo "Palavra válida!";
} else {
    $suggestions = $checker->getSuggestions('ideia');
    echo "Você quis dizer: " . implode(', ', $suggestions);
}

$checker->isValid('idéia'); // false (rejeitado pelas regras gramaticais)
echo "Sugestão para 'idéia': " . $checker->getSuggestions('idéia')[0]; // ideia
```

### Com Palavras Customizadas
Você pode passar uma lista de palavras que devem ser sempre aceitas (ex: nomes de marcas).

```php
$checker = SpellingFactory::createDefault(['MinhaMarca', 'GeminiCLI']);
```

### Uso Avançado (Manual)
Se precisar de controle total ou suporte a outras línguas como **Inglês Americano**, monte seu próprio Composite:

```php
use Giovani\Spelling\Checkers\CompositeSpellingChecker;
use Giovani\Spelling\Checkers\AmericanEnglishRulesChecker;
use Giovani\Spelling\Checkers\EnchantChecker;

$composite = new CompositeSpellingChecker();

// Garante ortografia US (color vs colour) e capitalização (pronome 'I')
$composite->addChecker(new AmericanEnglishRulesChecker());
$composite->addChecker(new EnchantChecker('en_US'));

$composite->isValid('color'); // true
$composite->isValid('colour'); // false (rejeitado pelas regras US)
```
