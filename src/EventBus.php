<?php

namespace Coders\Events;

/**
 * Event Bus class
 * @package Code\Events
 * @author Irek Kubicki <irek@codebuilders.pl>
 */
class EventBus
{

    /** @var Listener[] $listeners */
    protected array $listeners = [];

    /**
     * Register an event listener for a specific event type
     */
    public function on(string $eventType, callable $callback, ?string $target = null): self
    {
        if (!isset($this->listeners[$eventType])) {
            $this->listeners[$eventType] = $this->getListener();
        }
        $this->listeners[$eventType]->addCallback($callback, $target);
        return $this;
    }

    /**
     * Emit an event to registered listeners
     */
    public function emit(Event $event): mixed
    {
        if (isset($this->listeners[$event->type])) {
            return $this->listeners[$event->type]->handle($event);
        }
        return null;
    }

    /**
     * Create a new listener instance
     */
    public function getListener(): Listener
    {
        return new Listener($this);
    }

    /**
     * Create a new event instance
     */
    public function getEvent(string $type, mixed $data = null, ?string $target = null): Event
    {
        return new Event($type, $data, $target);
    }
}
