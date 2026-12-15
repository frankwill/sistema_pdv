<?php

namespace PDV\Api\Domain\Inventory;

use DateTimeInterface;
use DomainException;

class Inventory
{
  public function __construct(
    public int $productId,
    private string $type,
    private int $quantity,
    public string $description,
    public ?DateTimeInterface $createdAt = null,
    public ?DateTimeInterface $modifiedAt = null,
    public ?int $userId = null
  ) {}

  public function quantity()
  {
    if ($this->quantity <= 0) {
      throw new DomainException('A quantidade da movimentação deve ser maior que zero.');
    }

    return $this->quantity;
  }

  public function type()
  {
    if ($this->type === 'in' && $this->type === 'out') {
      throw new DomainException('Tipo de movimentação inválido.');
    }

    return $this->type;
  }
}
