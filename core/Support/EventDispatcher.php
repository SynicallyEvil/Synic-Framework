<?php

namespace Synic\Core\Support;

/** Simple in-process event dispatcher. */
final class EventDispatcher
{
    private array $listeners = [];
    public function listen(string $event, callable $listener): void { $this->listeners[$event][] = $listener; }
    public function dispatch(object $event): object
    {
        foreach ($this->listeners[$event::class] ?? [] as $listener) $listener($event);
        return $event;
    }
}
