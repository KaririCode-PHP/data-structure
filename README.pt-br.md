# KaririCode Data Structure

[![CI](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/data-structure)](https://packagist.org/packages/kariricode/data-structure)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

Listas, pilhas, filas, mapas, conjuntos e heaps tipados para PHP, como ArrayList, LinkedList, HashMap e TreeMap.

O **KaririCode Data Structure** é um componente que fornece uma coleção de estruturas de dados avançadas implementadas em PHP, com foco em tipagem forte e princípios de programação orientada a objetos. Ele inclui implementações de diversas estruturas comuns, como arrays dinâmicos, listas encadeadas, heaps, filas, mapas, conjuntos e pilhas.

[English](README.md)

## Sumário

- [Recursos](#recursos)
- [Requisitos](#requisitos)
- [Instalação](#instalação)
- [Uso](#uso)
- [Limites](#limites)
- [Conformidade](#conformidade)
- [Compatibilidade](#compatibilidade)
- [Desenvolvimento](#desenvolvimento)
- [Documentação](#documentação)
- [Segurança](#segurança)
- [Contribuição](#contribuição)
- [Histórico de mudanças](#histórico-de-mudanças)
- [Licença](#licença)

## Recursos

- **ArrayList**: Um array dinâmico que oferece acesso rápido e complexidade amortizada O(1) para adicionar elementos.
- **LinkedList**: Uma lista duplamente encadeada com inserção e remoção O(1) nas extremidades e O(n) para acesso em índices arbitrários.
- **BinaryHeap**: Um heap binário (min-heap ou max-heap) com O(log n) para inserção, remoção e polling.
- **HashMap**: Um mapa baseado em hash que oferece complexidade média de O(1) para as operações `put`, `get` e `remove`.
- **TreeMap**: Um mapa implementado como uma árvore rubro-negra, com complexidade O(log n) para `put`, `get` e `remove`.
- **TreeSet**: Um conjunto implementado com base no `TreeMap`, garantindo que os elementos sejam armazenados em ordem.
- **ArrayDeque**: Uma fila de duas extremidades usando um array circular com operações amortizadas O(1) nas duas extremidades.
- **ArrayStack**: Uma pilha implementada usando um array dinâmico, fornecendo complexidade O(1) para `push`, `pop` e `peek`.

## Requisitos

- PHP ^8.3
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.0

## Instalação

Para instalar o componente **KaririCode DataStructure**, utilize o seguinte comando:

```bash
composer require kariricode/data-structure
```

## Uso

### Exemplo de ArrayList

```php
use KaririCode\DataStructure\Collection\ArrayList;

$list = new ArrayList();
$list->add("Item 1");
$list->add("Item 2");
echo $list->get(0); // Saída: Item 1
```

### Exemplo de LinkedList

```php
use KaririCode\DataStructure\Collection\LinkedList;

$linkedList = new LinkedList();
$linkedList->add("Primeiro");
$linkedList->add("Segundo");
$linkedList->remove("Primeiro");
```

### Exemplo de BinaryHeap

```php
use KaririCode\DataStructure\Heap\BinaryHeap;

$heap = new BinaryHeap();
$heap->add(10);
$heap->add(5);
$heap->add(20);
echo $heap->poll(); // Saída: 5 (min-heap por padrão)
```

### Exemplo de HashMap

```php
use KaririCode\DataStructure\Map\HashMap;

$map = new HashMap();
$map->put("chave1", "valor1");
echo $map->get("chave1"); // Saída: valor1
```

### Exemplo de TreeSet

```php
use KaririCode\DataStructure\Set\TreeSet;

$set = new TreeSet();
$set->add("valor1");
$set->add("valor2");
echo $set->contains("valor1"); // Saída: true
```

### Exemplo de ArrayStack

```php
use KaririCode\DataStructure\Stack\ArrayStack;

$stack = new ArrayStack();
$stack->push("Primeiro");
$stack->push("Segundo");
echo $stack->peek(); // Saída: Segundo
$stack->pop();       // Remove "Segundo"
```

### Exemplo de ArrayDeque

```php
use KaririCode\DataStructure\Queue\ArrayDeque;

$deque = new ArrayDeque();
$deque->addFirst("Primeiro");
$deque->addLast("Último");
echo $deque->peekLast(); // Saída: Último
$deque->removeLast();    // Remove "Último"
```

## Limites

- Nenhuma coleção limita o próprio tamanho: uma coleção preenchida com entrada não confiável pode esgotar a memória ([SECURITY.md](SECURITY.md)).
- `TreeMap`, `TreeSet` e `BinaryHeap` ordenam as chaves pela comparação do PHP: chaves de tipos diferentes se comparam como o PHP as compara.
- As chaves de `ArrayList` são ints ou strings; qualquer outro tipo de chave é recusado em tempo de execução.
- `BinaryHeap::insert()` com índice existe pelo contrato `Collection` e refaz o heap em seguida: a ordem do heap, não o índice, decide onde o elemento fica.
- As coleções guardam `mixed`: não carregam tipos genéricos para a análise estática.

## Conformidade

Esta revisão declara a KaririCode Specification 4.6.0, a ARFA 1.3 nível 1 e a ASVS 5.0 nível 1 (`composer.json`, `extra.kariricode`). O registro de qualidade, medido na execução de CI da revisão, é o [QD-V460-COMPLIANCE](docs/quality/QD-V460-COMPLIANCE.md).

## Compatibilidade

Os 12 tipos públicos marcados com `@api` estão cobertos: dentro da 1.x, uma release não remove nem renomeia um tipo, um método público, uma propriedade pública, uma constante ou um caso de enum, e não muda uma assinatura de um jeito que quebre quem a chama (KaririCode Specification 4.6 §32.3). O tipo marcado com `@internal` é implementação: outros pacotes não o usam, e ele pode mudar em qualquer release. Textos de mensagem, desempenho e formatos de cache ou serializados não fazem parte da promessa.

## Desenvolvimento

Este pacote não mantém ferramentas de QA no `require-dev`. O [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) instala PHPUnit, PHPStan, Psalm, PHP-CS-Fixer e Rector em `.kcode/` (ignorado pelo git) na primeira vez que um comando precisa deles.

Instale o `kcode` uma vez (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/download/v1.3.1/kcode.phar
chmod +x kcode.phar
sudo mv kcode.phar /usr/local/bin/kcode
```

Na raiz do repositório:

```bash
composer install          # só as dependências de runtime
kcode init                # gera .kcode/ e instala o toolchain (primeira vez)
kcode test                # PHPUnit (--coverage, --suite=Unit, qualquer opção do PHPUnit)
kcode analyse             # PHPStan e depois Psalm
kcode cs:fix              # aplica o estilo de código (--check só relata)
kcode quality             # o gate do CI: cs-fixer, PHPStan, Psalm, PHPUnit
kcode quality --docker    # o mesmo gate dentro do container PHP do kcode
```

Ajustes do projeto ficam em `devkit.php` (`kcode init --config` gera um modelo); rode `kcode init` depois de editá-lo. `kcode clean --all` remove `.kcode/`.

## Documentação

- [QD-V460-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V460-COMPLIANCE.md): os gates da Specification 4.6.0, medidos no CI.

## Segurança

Relate vulnerabilidades em particular pelos
[avisos de segurança do GitHub](https://github.com/KaririCode-PHP/data-structure/security/advisories/new);
não abra issue pública.

## Contribuição

Dúvidas e relatos de bugs vão para as
[issues do GitHub](https://github.com/KaririCode-PHP/data-structure/issues);
pull requests precisam passar em os gates do CI.

## Histórico de mudanças

Veja o [CHANGELOG.md](CHANGELOG.md).

## Licença

[MIT](https://github.com/KaririCode-PHP/devkit/blob/main/LICENSE) © Walmir Silva / KaririCode Framework
