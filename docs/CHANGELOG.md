# Changelog

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.

## [1.1.0] - 2026-04-24
### Adicionado
- `PortugueseRulesChecker`: Validador de regras da Reforma Ortográfica (fim do trema, novos acentos em ditongos) e convenções de pt_BR (meses/dias em minúsculo).
- `AmericanEnglishRulesChecker`: Validador de ortografia US (vs UK) e capitalização (pronome 'I', meses/dias em maiúsculo).
- Integração do `PortugueseRulesChecker` no `SpellingFactory::createDefault()`.

## [1.0.0] - 2026-04-24
### Adicionado
- Estrutura inicial do projeto com padrão Composite.
- Interface `SpellingCheckerInterface`.
- `EnchantChecker` para suporte a dicionários do sistema.
- `InflectorChecker` utilizando Doctrine Inflector.
- `CompositeSpellingChecker` para validação unânime.
- Suíte de testes unitários com PHPUnit.
