<?php

namespace PDV\Api\Domain\Clients;

use DateTimeInterface;

class Clients
{
  public function __construct(
    public string $name,
    private Cpf $cpf,
    public string $cnpj,
    public string $phone,
    public string $email,
    public string $city,
    public string $state,
    public string $zipCode,
    public ?int $id = null,
    public ?DateTimeInterface $createdAt = null,
    public ?DateTimeInterface $modifiedAt = null
  ) {}

  public function cpf(): string
  {
    return $this->cpf->cpf();
  }
}