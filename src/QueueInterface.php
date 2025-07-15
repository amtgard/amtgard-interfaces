<?php

namespace Amtgard\Interfaces;

interface QueueInterface
{
    function enqueue(String $key, mixed $message, bool $replace = true): mixed;

    public function dequeue($count = 1): array;
}