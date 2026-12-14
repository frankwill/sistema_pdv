<?php

namespace PDV\Api\Domain\Clients;

interface ClientsRepository
{
  public function all(): array;
  public function add(Clients $clients): bool;
  public function edit(Clients $clients): bool;
  public function delete(string $id): bool;
}
