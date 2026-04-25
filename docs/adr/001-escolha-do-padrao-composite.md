# 📄 ADR 001: *Escolha do Padrão Composite para Validação Ortográfica*

**Autor:** *Giovani Fernandes*  
**Data:** *2026-04-24*  
**Status:** *Aceito*

---

## 🧭 Contexto

Estamos desenvolvendo um sistema de verificação ortográfica em Laravel 12 que precisa suportar múltiplos motores de validação.

### Situação atual
Não existe uma abstração unificada para validar ortografia utilizando diferentes mecanismos.

### Problema
Cada motor de validação (como Enchant, Inflector, APIs externas ou dicionários próprios) possui sua própria implementação, o que pode gerar:

* Alto acoplamento no código cliente
* Dificuldade de manutenção
* Baixa escalabilidade para inclusão de novos validadores

### Requisitos

* Permitir múltiplos validadores simultaneamente  
* Manter baixo acoplamento  
* Facilitar extensibilidade  
* Não expor detalhes de implementação ao cliente  

---

## 🔍 Alternativas Consideradas

### 1. *Uso direto de um único validador*

* ✔ Vantagens:
  * Simplicidade de implementação  
  * Menor complexidade inicial  
* ❌ Desvantagens:
  * Não escalável  
  * Alto acoplamento  
  * Difícil substituição ou extensão  

---

### 2. *Strategy Pattern*

* ✔ Vantagens:
  * Permite trocar algoritmos dinamicamente  
  * Boa separação de responsabilidades  
* ❌ Desvantagens:
  * Trabalha com apenas uma estratégia por vez  
  * Não atende bem ao uso combinado de múltiplos validadores  

---

### 3. *Composite Pattern*

* ✔ Vantagens:
  * Permite tratar múltiplos validadores como um único  
  * Facilita composição de regras  
  * Alta extensibilidade  
* ❌ Desvantagens:
  * Debug pode ser mais complexo  
  * Pode aumentar a profundidade de chamadas  

---

## ✅ Decisão

Foi adotado o padrão **Composite** para estruturar o sistema de validação ortográfica.

### Diretrizes

* Todos os validadores devem implementar uma interface comum  
* Um validador composto (Composite) será responsável por orquestrar múltiplos validadores  
* O cliente interage apenas com a abstração, sem conhecer implementações específicas  
* Novos validadores podem ser adicionados sem alterar o código existente  

---

## 🧪 Exemplos de Implementação *(opcional)*

### 📁 Estrutura

```text
app/
 └── Services/
      └── SpellCheck/
           ├── Contracts/
           │    └── SpellCheckerInterface.php
           ├── Checkers/
           │    ├── EnchantChecker.php
           │    ├── ApiChecker.php
           │    └── DictionaryChecker.php
           └── CompositeSpellChecker.php
````

---

### 🧱 Exemplo

```php
interface SpellCheckerInterface {
    public function check(string $text): array;
}
```

```php
class CompositeSpellChecker implements SpellCheckerInterface
{
    protected array $checkers = [];

    public function addChecker(SpellCheckerInterface $checker)
    {
        $this->checkers[] = $checker;
    }

    public function check(string $text): array
    {
        $errors = [];

        foreach ($this->checkers as $checker) {
            $errors = array_merge($errors, $checker->check($text));
        }

        return $errors;
    }
}
```

---

### ⚙️ Integração

```php
$composite = new CompositeSpellChecker();
$composite->addChecker(new EnchantChecker());
$composite->addChecker(new ApiChecker());

$result = $composite->check("Texto com erro");
```

---

## 📊 Consequências

### ✔ Impactos Positivos

* Facilidade para adicionar novos motores de validação
* Redução do acoplamento no código cliente
* Melhor organização e escalabilidade da arquitetura

---

### ⚠️ Trade-offs / Impactos Negativos

* Debug pode ser mais difícil em cadeias longas de validação
* Pequeno aumento de complexidade estrutural
* Possível sobrecarga de processamento ao usar múltiplos validadores

---

## 🔗 Relacionamentos *(opcional)*

* Depende de: Definição de interfaces de validação
* Pode se integrar com: sistemas de NLP ou APIs externas

---

## 📝 Notas Adicionais *(opcional)*

* O padrão Composite é especialmente útil quando múltiplas regras precisam ser aplicadas em conjunto
* Pode evoluir futuramente para suportar:

  * Prioridade de validadores
  * Curto-circuito (parar na primeira falha)
  * Logs detalhados por checker

```