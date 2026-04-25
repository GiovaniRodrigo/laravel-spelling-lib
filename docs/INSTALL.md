# Guia de Instalação

### Pré-requisitos
- **PHP**: ^8.1
- **Extensão Enchant**: Deve estar habilitada no `php.ini`.
- **Dicionários de Sistema**: Para validar português brasileiro, você precisa dos dicionários instalados no SO:
    - **Ubuntu/Debian**: `sudo apt-get install aspell-pt-br hunspell-pt-br`
    - **MacOS**: `brew install enchant`

### Instalação via Composer
```bash
composer require giovani/spelling
```

### Verificação de Ambiente
Você pode verificar se a extensão está ativa rodando:
```bash
php -m | grep enchant
```
