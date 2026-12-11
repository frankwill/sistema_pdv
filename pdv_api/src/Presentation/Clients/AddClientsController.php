<?php

namespace PDV\Api\Presentation\Clients;

use PDV\Api\Domain\Clients\Clients;
use PDV\Api\Domain\Clients\ClientsRepository;
use PDV\Api\Domain\Clients\Cpf;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class AddClientsController implements RequestHandlerInterface
{
  public function __construct(private ClientsRepository $clientsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);
    if (!is_array($parameters)) {
      return Response::json('Invalid body params', 400);
    }

    $name = filter_var($parameters['name'] ?? null);
    $cpf = filter_var($parameters['cpf'] ?? null);
    $cnpj = filter_var($parameters['cnpj'] ?? null);
    $email = filter_var($parameters['email'] ?? null);
    $phone = filter_var($parameters['phone'] ?? null);
    $city = filter_var($parameters['city'] ?? null);
    $state = filter_var($parameters['state'] ?? null);
    $zipCode = filter_var($parameters['zipCode'] ?? null);

    if (
      !$name ||
      !$email ||
      !$phone ||
      !$city ||
      !$state ||
      !$zipCode
    ) {
      return Response::json('Invalid or missing purchase data', 400);
    }

    $client = new Clients(
      $name,
      new Cpf($cpf),
      $cnpj,
      $phone,
      $email,
      $city,
      $state,
      $zipCode
    );

    $result = $this->clientsRepository->add($client);

    if(!$result) {
      return Response::json('Não foi possível cadastrar o cliente no momento', 500);
    }

    return Response::json('Cliente cadastrado com sucesso', 201);
  }
}
