<?php

namespace App\Domain\Shared;

use App\Domain\Shared\ValueObjects\Uuid;

abstract class Entity
{
    protected Uuid $id;
    protected array $domainEvents = [];

    public function __construct(?Uuid $id = null)
    {
        $this->id = $id ?? new Uuid();
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function pullDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }

    protected function recordDomainEvent($event): void
    {
        $this->domainEvents[] = $event;
    }

    public function equals(Entity $other): bool
    {
        return $this->getId()->value() === $other->getId()->value()
            && get_class($this) === get_class($other);
    }
}
