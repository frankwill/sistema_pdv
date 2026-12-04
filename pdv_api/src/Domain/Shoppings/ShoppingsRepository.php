<?php

namespace PDV\Api\Domain\Shoppings;

interface ShoppingsRepository
{
  public function save(Shoppings $shoppings): bool;
}
