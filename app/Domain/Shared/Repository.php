<?php

namespace App\Domain\Shared;

use App\Domain\Shared\Entity;
use App\Domain\Shared\ValueObjects\Uuid;
use Illuminate\Support\Collection;

interface Repository
{
    public function all(): Collection;
    public function find(Uuid $id): ?Entity;
    public function findBy(string $field, string $value): ?Entity;
    public function save(Entity $entity): void;
    public function delete(Entity $entity): void;
}
