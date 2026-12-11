<?php

namespace PDV\Api\Domain\Clients;

interface ClientsRepository
{
  public function all(): array;
  public function add(Clients $clients): bool;
}
