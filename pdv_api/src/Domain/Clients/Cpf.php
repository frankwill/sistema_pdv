<?php

namespace PDV\Api\Domain\Clients;

use InvalidArgumentException;

class Cpf
{
  private string $cpf;

  public function __construct(string $cpf) {
    if (!$this->cpfValidate($cpf)) {
      throw new InvalidArgumentException('Invalid CPF');
    }

    $this->cpf = $this->cpfSanitizing($cpf);
  }

  public function cpf(): string
  {
    return $this->cpf;
  }

  private function cpfSanitizing(string $cpf): string
  {
    return preg_replace('/[^0-9]/is', '', $cpf);
  }

  private function cpfValidate(string $cpf): bool
  {
    $cpfSanitized = $this->cpfSanitizing($cpf);

    if (strlen($cpfSanitized) != 11) return false;
    if (preg_match('/(\d)\1{10}/', $cpfSanitized)) return false;

    for ($t = 9; $t < 11; $t++) {
      for ($d = 0, $c = 0; $c < $t; $c++) {
        $d += $cpfSanitized[$c] * (($t + 1) - $c);
      }
      $d = ((10 * $d) % 11) % 10;
      if ($cpfSanitized[$c] != $d) {
        return false;
      }
    }
    return true;
  }
}

