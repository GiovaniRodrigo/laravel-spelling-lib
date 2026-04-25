# Guia de Uso

### Uso Simplificado (Recomendado)
A `SpellingFactory` entrega um validador pronto com as melhores configurações padrão.

```php
use Giovani\Spelling\SpellingFactory;

// Cria o checker padrão (Inflector + Enchant pt_BR)
$checker = SpellingFactory::createDefault();

if ($checker->isValid('computador')) {
    echo "Palavra válida!";
}
```

### Com Palavras Customizadas
Você pode passar uma lista de palavras que devem ser sempre aceitas (ex: nomes de marcas).

```php
$checker = SpellingFactory::createDefault(['MinhaMarca', 'GeminiCLI']);
```

### Uso Avançado (Manual)
Se precisar de controle total, monte seu próprio Composite:

```php
use Giovani\Spelling\Checkers\CompositeSpellingChecker;
use Giovani\Spelling\Checkers\SimpleSpellingChecker;
use Giovani\Spelling\Checkers\EnchantChecker;

$composite = new CompositeSpellingChecker();
$composite->addChecker(new SimpleSpellingChecker(['whitelist', 'ok']));
$composite->addChecker(new EnchantChecker('pt_BR'));

$composite->isValid('ok'); // true
```
