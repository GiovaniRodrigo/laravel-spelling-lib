# Arquitetura do Projeto

Este projeto utiliza o padrão de design **Composite** para gerenciar múltiplos validadores ortográficos de forma transparente.

## Componentes Principais

- **SpellingCheckerInterface**: Abstração (Component) que define o contrato de validação.
- **CompositeSpellingChecker**: O Composite que agrupa diferentes validadores e decide a validade baseada na unanimidade.
- **Checkers Concretos (Leafs)**:
    - **EnchantChecker**: Validação baseada em dicionários do sistema (GNU Enchant).
    - **InflectorChecker**: Validação/Normalização baseada no Doctrine Inflector.
    - **PortugueseRulesChecker**: Validação de regras da Reforma Ortográfica e convenções de pt_BR.
    - **AmericanEnglishRulesChecker**: Validação de ortografia e capitalização padrão US English.

## Tecnologias
- PHP 8.1+
- [Doctrine Inflector](https://www.doctrine-project.org/projects/inflector.html)
- [PHP Enchant Extension](https://www.php.net/manual/pt_BR/book.enchant.php)
