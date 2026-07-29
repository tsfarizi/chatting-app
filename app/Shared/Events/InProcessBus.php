<?php

namespace App\Shared\Events;

final class InProcessBus implements EventBusInterface
{
    private array $subscribers = [];

    public function dispatch(object $event): void
    {
        $eventClass = get_class($event);

        if (!isset($this->subscribers[$eventClass])) {
            return;
        }

        foreach ($this->subscribers[$eventClass] as $handler) {
            $handler($event);
        }
    }

    public function subscribe(string $eventClass, callable $handler): void
    {
        $this->subscribers[$eventClass][] = $handler;
    }
}
