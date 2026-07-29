<?php

namespace App\Shared\Events;

interface EventBusInterface
{
    public function dispatch(object $event): void;

    public function subscribe(string $eventClass, callable $handler): void;
}
