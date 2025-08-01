<?php

namespace Amtgard\Interface;

interface PubSubQueueInterface
{
    public function addQueue(String $queueName, SetQueueInterface $setQueue): String;

    public function redrive($queueName);

    public function subscribe(String $queueName, callable $callback, callable $failure = null): String;

    public function callConsumers(String $queueName, $count = 1);

    public function unsubscribe(String $queueName);

    public function publish(String $queueName, \JsonSerializable|string $key, \JsonSerializable|string $message, bool $replace = true): mixed;


}