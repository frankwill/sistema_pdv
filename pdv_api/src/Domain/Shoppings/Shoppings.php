<?php

namespace PDV\Api\Domain\Shoppings;

use DateTimeInterface;

class Shoppings
{
  public function __construct(
    private int $userId,
    private int $total,
    private int $paymentMethod,
    private ?int $id,
    private ?DateTimeInterface $createdAt = null,
    private ?int $clientId = null,
  ) {}
}
