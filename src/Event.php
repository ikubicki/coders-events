<?php

namespace Coders\Events;

/**
 * Event class
 * @package Code\Events
 * @author Irek Kubicki <irek@codebuilders.pl>
 */
class Event
{
    public string $type;
    public mixed $data = null;
    public ?string $target = null;

    /**
     * Event constructor.
     */
    public function __construct(string $type, mixed $data = null, ?string $target = null)
    {
        $this->type = $type;
        $this->data = $data;
        $this->target = $target;
    }
}
