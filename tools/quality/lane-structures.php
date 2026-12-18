<?php

declare(strict_types=1);

/*
 * Instruction lane data-structure-ops (KaririCode Specification 4.8.1
 * §13.4, ADR-002): the work of the structures on the paths an application
 * runs them, a request at a time. Devkit passes the number of passes in
 * $argv[1] and counts the instructions of one steady pass. A pass builds
 * each structure afresh and runs it over the same 256 keys, in an order
 * fixed before the passes: a TreeMap and a HashMap take every key, are
 * read for each, and lose half; a TreeSet takes and checks every key; a
 * BinaryHeap takes every key and gives them back in order; an ArrayList
 * and an ArrayQueue take and give back every key.
 */

use KaririCode\DataStructure\Core\Collection\ArrayList;
use KaririCode\DataStructure\Core\Heap\BinaryHeap;
use KaririCode\DataStructure\Core\Map\HashMap;
use KaririCode\DataStructure\Core\Map\TreeMap;
use KaririCode\DataStructure\Core\Queue\ArrayQueue;
use KaririCode\DataStructure\Core\Set\TreeSet;

require __DIR__ . '/../../vendor/autoload.php';

const LANE_KEYS = 256;

// A fixed permutation of 0..255: 97 is coprime with 256, so the walk visits every key once.
$keys = [];

for ($step = 0; $step < LANE_KEYS; ++$step) {
    $keys[] = ($step * 97 + 13) % LANE_KEYS;
}

$passes = max(1, (int) ($argv[1] ?? 1));
$checksum = 0;

for ($pass = 0; $pass < $passes; ++$pass) {
    $checksum = 0;
    $tree = new TreeMap();
    $hash = new HashMap();
    $set = new TreeSet();
    $heap = new BinaryHeap();
    $list = new ArrayList();
    $queue = new ArrayQueue();

    foreach ($keys as $key) {
        $tree->put($key, $key * 2);
        $hash->put($key, $key * 3);
        $set->add($key);
        $heap->add($key);
        $list->add($key);
        $queue->enqueue($key);
    }

    foreach ($keys as $index => $key) {
        $checksum += (int) $tree->get($key) + (int) $hash->get($key) + ($set->contains($key) ? 1 : 0) + (int) $list->get($index);
    }

    foreach ($keys as $index => $key) {
        if ($index % 2 === 0) {
            $tree->remove($key);
            $hash->remove($key);
        }
    }

    for ($previous = -1; !$heap->isEmpty();) {
        $next = (int) $heap->poll();
        $checksum += $next > $previous ? 1 : 0;
        $previous = $next;
    }

    while (!$queue->isEmpty()) {
        $checksum += (int) $queue->dequeue();
    }

    $checksum += $tree->size() + $hash->size();
}

// Sum of 0..255 is 32,640: the maps give 2x and 3x of it, the list and the queue 1x each,
// the set 256 hits, the heap 256 ascending steps, and the maps keep 128 keys each.
if ($checksum !== 32_640 * 7 + 256 + 256 + 128 * 2) {
    fwrite(STDERR, "data-structure-ops: a lane total is off\n");
    exit(1);
}
