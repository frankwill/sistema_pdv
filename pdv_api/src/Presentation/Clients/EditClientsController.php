<?php

namespace PDV\Api\Presentation\Clients;

use PDV\Api\Domain\Clients\Clients;
use PDV\Api\Domain\Clients\ClientsRepository;
use PDV\Api\Domain\Clients\Cpf;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class EditClientsController implements RequestHandlerInterface
{

  public function __construct(private ClientsRepository $clientsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $parameters = $request->getAttribute('parsedBody', []);
    if (!is_array($parameters)) {
      return Response::json('Invalid body params', 400);
    }

    $id = filter_var($parameters['id'] ?? null);
    $name = filter_var($parameters['name'] ?? null);
    $cpf = filter_var($parameters['cpf'] ?? null);
    $cnpj = filter_var($parameters['cnpj'] ?? null);
    $email = filter_var($parameters['email'] ?? null);
    $phone = filter_var($parameters['phone'] ?? null);
    $city = filter_var($parameters['city'] ?? null);
    $state = filter_var($parameters['state'] ?? null);
    $zipCode = filter_var($parameters['zipCode'] ?? null);

    if (
      !$id ||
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

    $client->setId($id);

    $result = $this->clientsRepository->edit($client);

    if (!$result) {
      return Response::json('Não foi possível editar este cliente no momento', 500);
    }

    return Response::json('Cliente editado com sucesso', 200);
  }
}
