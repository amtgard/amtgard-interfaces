<?php

namespace Amtgard\Interface;

use Amtgard\Interface\EntryInterface;

interface QueueInterface
{
    function enqueue(EntryInterface $entry, bool $replace = true): mixed;

    public function dequeue(int $count = 1): array;
}