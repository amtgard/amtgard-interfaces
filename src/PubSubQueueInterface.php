<?php

namespace Amtgard\Interfaces;

interface PubSubQueueInterface
{
    public function addQueue(RedrivableQueueInterface $setQueue): String;

    public function redrive($queueName);

    public function subscribe(String $queueName, callable $callback, callable $failure = null): String;

    public function callConsumers(String $queueName, $count = 1);

    public function unsubscribe(String $queueName);

    public function publish(String $queueName, String $key, String $message, bool $replace = true): String;


}