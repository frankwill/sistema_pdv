<?php

namespace PDV\Api\Domain\Clients;

use DateTimeInterface;

class Clients
{
  public function __construct(
    private string $name,
    private Cpf $cpf,
    private string $cnpj,
    private string $phone,
    private string $email,
    private string $city,
    private string $state,
    private string $zipCode,
    private ?int $id = null,
    private ?DateTimeInterface $createdAt = null,
    private ?DateTimeInterface $modifiedAt = null
  ) {}

  public function cpf(): string
  {
    return $this->cpf->cpf();
  }
}