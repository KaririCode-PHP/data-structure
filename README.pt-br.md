# KaririCode Data Structure

[![CI](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/data-structure/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/kariricode/data-structure)](https://packagist.org/packages/kariricode/data-structure)
[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![ARFA](https://img.shields.io/badge/ARFA-1.3%20level%201-blue)](#conformidade)
[![ASVS](https://img.shields.io/badge/ASVS-5.0%20level%201-blue)](SECURITY.md)
[![Spec](https://img.shields.io/badge/Spec-4.12.0-blue)](https://github.com/KaririCode-PHP/specification/releases/tag/v4.12.0)

Listas, pilhas, filas, mapas, conjuntos e heaps para PHP: ArrayList, LinkedList, BinaryHeap, HashMap, TreeMap e mais.

Um array do PHP pode fazer papel de lista, fila, mapa e conjunto, mas o código que
o usa não diz qual deles é, e deixa a ordem, a prioridade e o caso vazio por conta
de quem chama. Esta biblioteca dá a cada necessidade a sua classe, com as operações
que cabem a ela.

Use-a para executar primeiro a tarefa mais urgente, processar trabalho na ordem de
chegada, manter resultados ordenados por chave enquanto eles chegam ou comparar dois
conjuntos de permissões. As estruturas vivem na memória de um processo PHP: sem
framework, sem extensão e sem serviço em execução.

[English](README.md)

## Sumário

- [Visão geral](#visão-geral)
- [Recursos](#recursos)
- [Requisitos](#requisitos)
- [Instalação](#instalação)
- [Uso](#uso)
- [Limites](#limites)
- [Erros](#erros)
- [De getItems() para items()](#de-getitems-para-items)
- [Atualizando da 1.x](#atualizando-da-1x)
- [Conformidade](#conformidade)
- [Compatibilidade](#compatibilidade)
- [Desenvolvimento](#desenvolvimento)
- [Documentação](#documentação)
- [Segurança](#segurança)
- [Contribuição](#contribuição)
- [Histórico de mudanças](#histórico-de-mudanças)
- [Licença](#licença)

## Visão geral

Escolha a estrutura pelo jeito como você retira os valores: na ordem de chegada, o
último primeiro, por prioridade, por chave ou em ordem. Cada classe mantém essa ordem
a cada escrita e implementa uma interface do kariricode/contract, de modo que o seu
código pode pedir uma `Queue` ou um `Map`, e não uma implementação.

| Você quer … | Use | Veja |
|---|---|---|
| Guardar um lote na ordem de inserção e ler pela posição | `ArrayList` | [Exemplo](#arraylist-manter-a-ordem-de-um-lote-em-memória) |
| Tratar trabalho na ordem de chegada | `ArrayQueue` | [Exemplo](#exemplo-de-arrayqueue) |
| Pôr e tirar trabalho das duas pontas, como numa janela deslizante | `ArrayDeque` | [Exemplo](#exemplo-de-arraydeque) |
| Desfazer o último passo ou percorrer uma árvore em profundidade | `ArrayStack` | [Exemplo](#exemplo-de-arraystack) |
| Pegar em seguida a tarefa mais urgente, ou o menor ou o maior valor | `BinaryHeap` | [Exemplo](#exemplo-de-binaryheap) |
| Buscar um valor pela chave | `HashMap` | [Exemplo](#exemplo-de-hashmap) |
| Manter um relatório ou uma agenda ordenados por chave enquanto se enchem | `TreeMap` | [Exemplo](#exemplo-de-treemap) |
| Manter valores únicos e ordenados, e comparar dois grupos deles | `TreeSet` | [Exemplo](#exemplo-de-treeset) |

A biblioteca guarda valores e nada mais. A aplicação limita quantos guarda e os valida,
e os grava em arquivo ou banco quando precisam sobreviver ao processo. Para jobs que
outros processos executam, use o kariricode/queue; para valores que expiram, o
kariricode/cache.

## Recursos

| Família | Classe | Ordem | Custo das operações principais |
|---|---|---|---|
| Listas | [`ArrayList`](#arraylist-manter-a-ordem-de-um-lote-em-memória) | inserção | acrescentar O(1) amortizado, ler e trocar por índice O(1), buscar ou remover por valor O(n) |
| Listas | [`LinkedList`](#exemplo-de-linkedlist) | inserção | acrescentar O(1); ler por índice, buscar e remover por valor O(n), sem mover os outros valores |
| Filas | [`ArrayQueue`](#exemplo-de-arrayqueue) | o primeiro a entrar sai primeiro | pôr e tirar O(1) amortizado |
| Filas | [`ArrayDeque`](#exemplo-de-arraydeque) | as duas pontas | pôr e tirar em qualquer ponta O(1) amortizado |
| Pilha | [`ArrayStack`](#exemplo-de-arraystack) | o último a entrar sai primeiro | `push`, `pop` e `peek` O(1) |
| Heap | [`BinaryHeap`](#exemplo-de-binaryheap) | o menor primeiro (`'min'`, o padrão) ou o maior primeiro (`'max'`) | pôr e tirar O(log n), espiar O(1), remover por valor O(n) |
| Mapas | [`HashMap`](#exemplo-de-hashmap) | inserção | gravar, ler e remover O(1) em média |
| Mapas | [`TreeMap`](#exemplo-de-treemap) | por chave (árvore rubro-negra) | gravar, ler e remover O(log n) |
| Conjunto | [`TreeSet`](#exemplo-de-treeset) | em ordem, sem valor repetido | pôr, buscar e remover O(log n) |

- **A sua prioridade** — um heap compara valores simples como o PHP compara, ou chama
  `compareTo()` quando os valores implementam `Comparable`, do kariricode/contract.
- **Operações de conjunto** — união, interseção e diferença devolvem um conjunto novo e
  deixam os dois operandos como estavam.
- **Ler tudo** — os mapas e o conjunto funcionam em `foreach`; as listas, as filas, a
  pilha, o `TreeMap` e o `TreeSet` dão os valores num array com `items()`.
- **Filas que crescem** — uma fila ou um deque recebe a capacidade inicial (16, se você
  não a definir) e a dobra quando enche.
- **Nós** — `LinkedList::find()` devolve o nó da lista com os seus vizinhos, e o pacote
  expõe um nó de árvore simples (`TreeNode`) e um rubro-negro (`TreeMapNode`) para uma
  árvore sua. Leia-os; mudar os vínculos de um nó que ainda é da lista quebra a lista.
- **Falhas tipadas** — um índice indisponível, uma chave de tipo errado ou uma
  capacidade inválida lança a sua própria classe de exceção, com um código
  ([Erros](#erros)).

## Requisitos

- PHP ^8.4
- [kariricode/contract](https://github.com/KaririCode-PHP/contract) ^2.0 || ^3.0
- [kariricode/exception](https://github.com/KaririCode-PHP/exception) ^3.0

## Instalação

```bash
composer require kariricode/data-structure
```

## Uso

### ArrayList: manter a ordem de um lote em memória

Depois de instalar o pacote, salve o exemplo inteiro como `batch.php` na raiz do
projeto Composer e rode `php -d zend.assertions=1 -d assert.exception=1 batch.php`.
Ele guarda dois identificadores de pedido na ordem de inserção.

```php
<?php

declare(strict_types=1);

use KaririCode\DataStructure\Core\Collection\ArrayList;

require_once 'vendor/autoload.php';

$orders = new ArrayList();
$orders->add('order-42');
$orders->add('order-43');
assert($orders->get(0) === 'order-42');
assert($orders->get(1) === 'order-43');
echo $orders->get(0) . PHP_EOL;
```

A saída esperada é `order-42`. Os outros exemplos usam o mesmo autoloader do Composer.

### Exemplo de LinkedList

```php
use KaririCode\DataStructure\Core\Collection\LinkedList;

$linkedList = new LinkedList();
$linkedList->add("Primeiro");
$linkedList->add("Segundo");
$linkedList->remove("Primeiro");
assert($linkedList->get(0) === "Segundo");
```

### Exemplo de ArrayQueue

```php
use KaririCode\DataStructure\Core\Queue\ArrayQueue;

$queue = new ArrayQueue();
$queue->enqueue("e-mail de boas-vindas");
$queue->enqueue("fatura");
assert($queue->dequeue() === "e-mail de boas-vindas");
assert($queue->peek() === "fatura");
```

### Exemplo de BinaryHeap

```php
use KaririCode\DataStructure\Core\Heap\BinaryHeap;

$heap = new BinaryHeap();
$heap->add(10);
$heap->add(5);
$heap->add(20);
assert($heap->poll() === 5); // min-heap por padrão
```

Valores que implementam `Comparable` decidem a própria prioridade:

```php
use KaririCode\Contract\DataStructure\Behavioral\Comparable;
use KaririCode\DataStructure\Core\Heap\BinaryHeap;

final readonly class Task implements Comparable
{
    public function __construct(public string $name, public int $urgency) {}

    public function compareTo(mixed $other): int
    {
        return $other instanceof self ? $this->urgency <=> $other->urgency : 1;
    }
}

$tasks = new BinaryHeap('max');
$tasks->add(new Task('enviar a newsletter', 1));
$tasks->add(new Task('capturar o pagamento', 9));
$next = $tasks->poll();
assert($next instanceof Task && $next->name === 'capturar o pagamento');
```

### Exemplo de HashMap

```php
use KaririCode\DataStructure\Core\Map\HashMap;

$map = new HashMap();
$map->put("chave1", "valor1");
assert($map->get("chave1") === "valor1");
```

### Exemplo de TreeMap

```php
use KaririCode\DataStructure\Core\Map\TreeMap;

$revenue = new TreeMap();
$revenue->put("2026-03", 310);
$revenue->put("2026-01", 120);
assert($revenue->keys() === ["2026-01", "2026-03"]);
assert($revenue->get("2026-03") === 310);
```

### Exemplo de TreeSet

```php
use KaririCode\DataStructure\Core\Set\TreeSet;

$set = new TreeSet();
$set->add("valor1");
$set->add("valor2");
assert($set->contains("valor1"));
```

Compare o que um usuário tem com o que uma tarefa exige:

```php
use KaririCode\DataStructure\Core\Set\TreeSet;

$granted = new TreeSet();
$granted->add("read");
$needed = new TreeSet();
$needed->add("write");
$needed->add("read");
assert($needed->difference($granted)->items() === ["write"]);
```

### Exemplo de ArrayStack

```php
use KaririCode\DataStructure\Core\Stack\ArrayStack;

$stack = new ArrayStack();
$stack->push("Primeiro");
$stack->push("Segundo");
assert($stack->peek() === "Segundo");
assert($stack->pop() === "Segundo");
assert($stack->peek() === "Primeiro");
```

### Exemplo de ArrayDeque

```php
use KaririCode\DataStructure\Core\Queue\ArrayDeque;

$deque = new ArrayDeque();
$deque->addFirst("Primeiro");
$deque->addLast("Último");
assert($deque->peekLast() === "Último");
assert($deque->removeLast() === "Último");
assert($deque->peekLast() === "Primeiro");
```

## Limites

- Nenhuma coleção limita o próprio tamanho: uma coleção preenchida com entrada não confiável pode esgotar a memória ([SECURITY.md](SECURITY.md)).
- As estruturas vivem num só processo e não são sincronizadas: nada é gravado e nada é compartilhado entre workers.
- Uma fila, uma pilha ou um heap vazios e uma chave ausente no mapa dão `null`. Se você mesmo guarda `null`, pergunte antes a `isEmpty()` ou `containsKey()`.
- `TreeMap` e `TreeSet` comparam strings numéricas como números, como o PHP faz: `"1"` e `"01"` são uma só chave. Não os use para distinguir códigos assim.
- `TreeMap::items()` e o `foreach` convertem as chaves em chaves de array do PHP: `1.2` e `1.7` viram uma só entrada. `keys()` e `values()` dão todas as entradas.
- `TreeMap`, `TreeSet` e `BinaryHeap` usam a comparação do PHP para valores comuns; o heap também aceita objetos que implementam `Comparable`. Use uma ordenação consistente e não misture domínios de chave incompatíveis.
- O `HashMap` normaliza chaves escalares como chaves de array do PHP: `1`, `true`, `"1"` e `1.9` são uma só chave. Uma chave que é objeto é guardada como o seu `spl_object_hash()`, e `keys()` devolve esse hash, não o objeto. O mapa mantém o objeto na memória até você remover a entrada ou limpar o mapa. Chaves de objetos pertencem ao mapa vivo; a serialização nativa não é suportada. Persista registros explícitos com identificadores escalares e valores ([ADR-004](docs/adr/ADR-004-object-key-serialization.md)).
- As chaves de `ArrayList` são ints ou strings; qualquer outro tipo de chave é recusado em tempo de execução.
- `BinaryHeap::insert()` existe pelo contrato `Heap`: ele acrescenta o elemento, e a ordem do heap, não o índice, decide onde ele fica. `add()` faz o mesmo sem índice.
- Somente `'min'` e `'max'` são aceitos; tipos inválidos lançam `InvalidHeapTypeException`. Se uma comparação lançar durante adição, inserção, extração ou remoção, a estrutura do heap permanece intacta. Efeitos do comparador e mutações reentrantes não são revertidos.
- `TreeMap` e `TreeSet` tratam objetos que o PHP não sabe ordenar, como instâncias de duas classes, como uma só chave: o conjunto fica com o primeiro e o mapa troca o valor.
- Valores de mesma prioridade saem de um `BinaryHeap` sem ordem fixa, e não na ordem de chegada.
- As coleções guardam `mixed`: não carregam tipos genéricos para a análise estática.

## Erros

Cada falha é uma classe final construída só pelos seus construtores
nomeados, um por regra, com um código do bloco DS 5400–5499 e uma mensagem
que começa com `[DS_54xx]` (ADR-001). Todas são falhas `Configuration` do
kariricode/contract: uma chamada que o código chamador errou, ou um defeito
do pacote; nenhuma cabe a quem fez a requisição corrigir.
`DataStructureException` pega todas as falhas, e `$errorCode` é um `DsCode`.

| Código | Classe | Estende | Construtores nomeados |
|---|---|---|---|
| 5400 | `InvalidCapacityException` | `\InvalidArgumentException` | `belowOne(int $capacity)` |
| 5401 | `InvalidKeyTypeException` | `\InvalidArgumentException` | `notIntOrString(string $type)`, `notScalarOrObject(string $type)` |
| 5402 | `IndexOutOfRangeException` | `\OutOfRangeException` | `noElementAt(int\|string $index)` |
| 5403 | `ElementNotFoundException` | `\OutOfRangeException` | `noEqualElement()` |
| 5404 | `RootReplacementException` | `\InvalidArgumentException` | `withoutParent()` |
| 5405 | `InvalidHeapTypeException` | `\InvalidArgumentException` | `unsupported()` |
| 5470 | `BrokenInvariantException` | `\LogicException` | um por invariante rubro-negra do `TreeMap` |

Nenhuma mensagem repete uma chave, um índice ou um valor (E-047): o índice,
a capacidade e o tipo da chave são dados tipados (`$index`, `$capacity`,
`$type`).

## De getItems() para items()

Desde a 2.2.0, `ArrayList`, `LinkedList`, `ArrayStack`, `ArrayQueue`, `ArrayDeque`, `TreeMap` e `TreeSet` dão os seus elementos com `items()`, o nome que o kariricode/contract 3.0 usa. `getItems()` está depreciado: devolve o mesmo array, não gera aviso e fica até a 3.0.0 deste pacote removê-lo.

- **Você chama `getItems()`:** chame `items()`. O PHPStan com `phpstan/phpstan-deprecation-rules` e o Psalm apontam as chamadas que restam.
- **O seu código recebe a interface `Collection`:** no Contract 2.x a interface só declara `getItems()`; mantenha essa chamada até passar para o Contract 3.0, ou peça a classe concreta.
- **Você estende uma estrutura e sobrescreve `getItems()`:** sobrescreva `items()`. `getItems()` o chama, e o `foreach` de um `TreeMap` também.
- **A sua subclasse já tem um método chamado `items()`:** ele precisa ser público e não estático, declarar o tipo de retorno `array` e não exigir argumento, senão o PHP se recusa a carregar a classe. Precisa também dar todos os elementos, porque `getItems()`, `addAll()` e o `foreach` de um `TreeMap` agora o leem, e tirá-los de `parent::items()`. Um que chama `getItems()`, o que funcionava na 2.1.0, chama a si mesmo até o PHP parar com um erro fatal.

Este pacote aceita o Contract 2.x e o 3.0. Com o Contract 3.0, o Composer instala o kariricode/exception 3.1 ou posterior, a primeira versão que o aceita. Se o seu código implementa ou chama as interfaces do Contract, exija no seu `composer.json` a versão major de que ele precisa.

## Atualizando da 1.x

- As estruturas passam para `Core/` (Spec §31): `KaririCode\DataStructure\Collection\` vira `KaririCode\DataStructure\Core\Collection\`, e o mesmo vale para `Heap`, `Map`, `Queue`, `Set`, `Stack` e `Tree`; `KaririCode\DataStructure\Node` vira `KaririCode\DataStructure\Core\Collection\Node`.
- As falhas acima substituem as exceções SPL soltas. Um `catch` de `\OutOfRangeException` ou `\InvalidArgumentException` continua valendo; um `catch (\RuntimeException)` em volta de `replaceWith()` passa a pegar `RootReplacementException`, e um `catch (\TypeError)` em volta de uma chave do `TreeMap` passa a pegar `InvalidKeyTypeException`.
- `ArrayList::get()` com uma chave que não é inteiro nem string lança `InvalidKeyTypeException` (5401), como `set()` já recusava; a 1.x tratava como fora do intervalo.
- `LinkedList::get()` e `set()` com um valor que a lista não tem lançam `ElementNotFoundException` (5403); com um índice que ela não alcança, `IndexOutOfRangeException` (5402).
- Exige PHP 8.4.

## Conformidade

Esta revisão declara a KaririCode Specification 4.12.0, a ARFA 1.3 nível 1 e a ASVS 5.0 nível 1 (`composer.json`, `extra.kariricode`). O registro de qualidade é o [QD-V4120-COMPLIANCE](docs/quality/QD-V4120-COMPLIANCE.md).

Os requisitos da ASVS estão mapeados em [SECURITY.md](SECURITY.md); os registros das versões anteriores ficam em [docs/quality](docs/quality).

## Compatibilidade

Os 21 tipos públicos marcados com `@api` estão cobertos: dentro da 2.x, uma release não remove nem renomeia um tipo, um método público, uma propriedade pública, uma constante ou um caso de enum, e não muda uma assinatura de um jeito que quebre quem a chama (KaririCode Specification §32.3). O tipo marcado com `@internal` é implementação: outros pacotes não o usam, e ele pode mudar em qualquer release. Textos de mensagem, desempenho e formatos de cache ou serializados não fazem parte da promessa.

A 2.1.0 faz três exceções, para corrigir resultados errados:

- O `HashMap` mantém um objeto-chave na memória até você remover a entrada ou limpar o mapa, e `serialize()` grava também os objetos-chave. Ele falha, com a exceção do próprio PHP, quando um deles não pode ser serializado, como uma closure ou um objeto que guarda uma. A 2.0.1 guardava só o hash do objeto-chave: `serialize()` nunca falhava por causa de um, mas um objeto novo podia encontrar a entrada de uma chave já liberada. Num mapa que você serializa, use inteiros ou strings como chaves ([Limites](#limites)).
- Um clone de `TreeMap` ou de `TreeSet` tem as suas próprias entradas. Na 2.0.1, uma escrita em um dos dois mudava também o outro. Se duas partes do seu código devem ver as mesmas entradas, dê às duas o mesmo objeto. Uma subclasse que declara `__clone()` precisa deixá-lo público, senão o PHP se recusa a carregar a classe, e precisa chamar `parent::__clone()`.
- `BinaryHeap::insert()` acrescenta o elemento, e o heap cresce em um. Na 2.0.1 o elemento substituía o que estava naquele índice. Para trocar um elemento, tire-o com `remove()` e ponha o novo com `add()`.

Elas não esperaram a 3.0, porque até lá um mapa podia dar o valor de outra chave, e uma escrita num clone ou um `insert()` podia perder entradas ([ADR-003](docs/adr/ADR-003-each-structure-keeps-its-own-entries.md)).

## Desenvolvimento

Este pacote não mantém ferramentas de QA no `require-dev`. O [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) instala PHPUnit, PHPStan, Psalm, PHP-CS-Fixer, Infection e as regras de complexidade, nas versões que o `devkit.php` fixa, em `.kcode/` (ignorado pelo git) na primeira vez que um comando precisa deles.

Instale uma vez a release do `kcode` que o [`ci.yml`](.github/workflows/ci.yml) fixa por versão e SHA-256 (PHP 8.4+).

Na raiz do repositório:

```bash
composer install          # só as dependências de runtime
kcode init                # o toolchain fixado em devkit.php, em .kcode/
composer check            # estilo, PHPStan, Psalm, complexidade, as suítes, mutação
composer test-conformance # as regras da Especificação, lidas do código
composer security         # validate, audit dos dois locks, varredura de segredos, testes fail-closed
composer perf-cachegrind  # a lane data-structure-ops contra a baseline (Valgrind; ADR-002)
```

Ajustes do projeto ficam em `devkit.php` (`kcode init --config` gera um modelo); rode `kcode init` depois de editá-lo. `kcode clean --all` remove `.kcode/`.

## Documentação

- [ADRs](docs/adr/): as decisões da 2.0.0, uma classe por falha e a lane das estruturas, e a da 2.1.0, cada estrutura guarda as suas próprias entradas.
- [QD-V4120-COMPLIANCE: kariricode/data-structure 2.2.0](docs/quality/QD-V4120-COMPLIANCE.md): os gates desta versão.
- [QD-V4110-COMPLIANCE: kariricode/data-structure 2.1.0](docs/quality/QD-V4110-COMPLIANCE.md): os gates da 2.1.0.
- [QD-V4103-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V4103-COMPLIANCE.md): os gates de um candidato anterior da 2.1.0.
- [Baseline do DevKit 1.14.0](docs/quality/DEVKIT-1140-BASELINE.md): as medições feitas quando as verificações de complexidade cognitiva mudaram.
- [QD-V480-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V480-COMPLIANCE.md): os gates da Specification 4.8.1, medidos no CI.
- [QD-V460-COMPLIANCE: kariricode/data-structure](docs/quality/QD-V460-COMPLIANCE.md): os gates da Specification 4.6.0, medidos no CI.

## Segurança

Relate vulnerabilidades em particular pelos
[avisos de segurança do GitHub](https://github.com/KaririCode-PHP/data-structure/security/advisories/new);
não abra issue pública.

## Contribuição

Dúvidas e relatos de bugs vão para as
[issues do GitHub](https://github.com/KaririCode-PHP/data-structure/issues);
pull requests precisam passar nos gates do CI.

## Histórico de mudanças

Veja o [CHANGELOG.md](CHANGELOG.md).

## Licença

[MIT](https://github.com/KaririCode-PHP/devkit/blob/main/LICENSE) © Walmir Silva / KaririCode Framework
