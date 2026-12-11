<?php

namespace PDV\Api\Infrastructure\Clients;

use PDV\Api\Domain\Clients\Clients;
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

  public function add(Clients $clients): bool
  {
    $query = "  INSERT INTO pdv.clients(
                    name
                  ,	cpf
                  ,	cnpj
                  ,	email
                  ,	phone
                  ,	city
                  ,	state
                  ,	zip_code
                ) 	VALUES	(
                    :name
                  ,	:cpf
                  ,	:cnpj
                  ,	:email
                  ,	:phone
                  ,	:city
                  ,	:state
                  ,	:zipCode
                )
    ";

    $statement = $this->connection->prepare($query);

    return $statement->execute([
      ':name' => $clients->name,
      ':cpf' => $clients->cpf(),
      ':cnpj' => $clients->cnpj,
      ':email' => $clients->email,
      ':phone' => $clients->phone,
      ':city' => $clients->city,
      ':state' => $clients->state,
      ':zipCode' => $clients->zipCode
    ]);
  }
}
