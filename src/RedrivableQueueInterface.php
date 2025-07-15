<?php

namespace Amtgard\Interfaces;

interface RedrivableQueueInterface extends QueueInterface
{
    public function redrive();

    public function commit(String $entry): mixed;
}