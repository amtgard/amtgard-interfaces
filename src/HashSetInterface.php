<?php

namespace Amtgard\Interface;

use Amtgard\Interface\EntryInterface;

interface HashSetInterface
{
    public function add(EntryInterface $entry): mixed;

    public function contains(EntryInterface $entry): bool;

    public function remove(EntryInterface $entry): mixed;

    public function get(EntryInterface $entry): mixed;

    public function getList(array $entries): array;
}