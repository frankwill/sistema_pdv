<?php

namespace PDV\Api\Domain\Shoppings;

use DateTimeInterface;

interface ShoppingsRepository
{
  public function save(Shoppings $shoppings): bool;
  public function sales(?DateTimeInterface $startDate = null, ?DateTimeInterface $endDate = null): array;
}
