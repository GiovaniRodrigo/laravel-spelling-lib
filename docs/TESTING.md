# Estratégia de Testes

Os testes são realizados utilizando o **PHPUnit**.

### Executando os testes
Para rodar todos os testes da biblioteca:
```bash
./vendor/bin/phpunit
```

### Estrutura de Testes
- **Unitários**: Testam os checkers individualmente (usando mocks para dependências externas).
- **Integração**: Validam a comunicação real com a extensão Enchant (requer ambiente configurado).
