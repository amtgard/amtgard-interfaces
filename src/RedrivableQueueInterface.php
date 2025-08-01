<?php

namespace Amtgard\Interface;

interface RedrivableQueueInterface extends QueueInterface
{
    public function redrive();

    public function commit(EntryInterface $entry): mixed;
}