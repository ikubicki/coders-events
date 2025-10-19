<?php

namespace Coders\Events;

/**
 * Base class for event listeners
 * @package Code\Events
 * @author Irek Kubicki <irek@codebuilders.pl>
 */
class Listener
{
    protected array $callbacks = [];
    protected ?EventBus $bus = null;

    /**
     * Listener constructor.
     */
    public function __construct(?EventBus $bus = null)
    {
        $this->bus = $bus;
    }

    /**
     * Add a callback for the listener and optionally assign it an ID
     * that can be used as a event target.
     */
    public function addCallback(callable $callback, ?string $id = null): self
    {
        if (empty($id)) {
            $this->callbacks[] = $callback;
        } else {
            $this->callbacks[$id] = $callback;
        }
        return $this;
    }

    /**
     * Handle the event by calling all registered callbacks for its type
     * or only the one matching the event target if specified.
     */
    public function handle(Event $event): mixed
    {
        $callbacks = $this->callbacks;
        if (!empty($event->target)) {
            $callback = $this->callbacks[$event->target] ?? null;
            $callbacks = $callback ? [$callback] : [];
        }
        foreach ($callbacks as $callback) {
            $result = call_user_func_array($callback, [$event, $this]);
            if ($result) {
                return $result;
            }
        }
        return null;
    }
}
