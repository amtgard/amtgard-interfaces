<?php

namespace Amtgard\Interface;

use Amtgard\Interface\EntryInterface;

interface SetQueueInterface
{
    public function enqueue(EntryInterface $entry, bool $replace = true): mixed;

    public function dequeue($count = 1): array;

    public function commit(EntryInterface $entry): mixed;

    public function redrive();
}