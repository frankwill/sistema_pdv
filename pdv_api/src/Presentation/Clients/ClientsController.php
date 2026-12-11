<?php

namespace PDV\Api\Presentation\Clients;

use PDV\Api\Domain\Clients\ClientsRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ClientsController implements RequestHandlerInterface
{
  public function __construct(private ClientsRepository $clientsRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $clients = $this->clientsRepository->all();
    return Response::json('Clientes encontrados', 200, $clients);
  }
}
