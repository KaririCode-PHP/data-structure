<?php

declare(strict_types=1);

namespace KaririCode\DataStructure\Tests\Fixture;

use KaririCode\Contract\DataStructure\Structural\Collection;

/**
 * A collection that has the name of Contract 2.x and the one of 3.0. The
 * installed version gives a meaning to one of them.
 */
interface CollectionWithBothNames extends Collection
{
    /**
     * @return array<array-key, mixed>
     */
    public function items(): array;

    /**
     * @return array<array-key, mixed>
     */
    public function getItems(): array;
}
