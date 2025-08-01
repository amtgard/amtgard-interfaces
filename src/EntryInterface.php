<?php

namespace Amtgard\Interface;

interface EntryInterface extends \JsonSerializable
{
    public function getHash(): string;

    public function getValue(): mixed;

    public function hasValue(): bool;
}