<?php

namespace PDV\Api\Infrastructure\Clients;

use PDV\Api\Domain\Clients\ClientsRepository;

class PdoClientsRepository implements ClientsRepository
{
  public function __construct(private \PDO $connection) {}

  public function all(): array
  {
    $query = "  SELECT
                    c.name		\"name\"
                  ,	c.cpf 		\"cpf\"
                  ,	c.cnpj 		\"cnpj\"
                  ,	c.email 	\"email\"
                  ,	c.phone 	\"phone\"
                  ,	c.city 		\"city\"
                FROM 	pdv.clients c
    ";

    $statement = $this->connection->query($query);
    return $statement->fetchAll();
  }
}
